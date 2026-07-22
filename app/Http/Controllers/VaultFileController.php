<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\VaultFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class VaultFileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $files = $user->vaultFiles()->latest()->get();
        $usedStorage = $files->sum('size');
        
        $admin = User::where('email', 'admin@vault.com')->first();
        $globalLimit = $admin ? $admin->global_max_upload_mb : 100;

        return view('vault.index', compact('files', 'usedStorage', 'globalLimit'));
    }

    public function store(Request $request)
    {
        // Get dynamic upload limit from admin
        $admin = User::where('email', 'admin@vault.com')->first();
        $limitMb = $admin ? $admin->global_max_upload_mb : 100;
        $limitKb = $limitMb * 1024;

        $request->validate([
            'file'        => 'required|file|max:' . $limitKb . '|mimes:pdf,png,jpg,jpeg,docx,xlsx,zip,txt',
            'description' => 'nullable|string|max:255',
        ], [
            'file.max' => 'The file size must not exceed ' . $limitMb . ' MB.'
        ]);

        $uploaded   = $request->file('file');
        $fileSize   = $uploaded->getSize();
        $user       = auth()->user();

        // Check storage limit
        if ($user->vaultFiles()->sum('size') + $fileSize > $user->storage_limit) {
            return back()->withErrors(['file' => 'Your storage capacity limit has been exceeded.']);
        }

        $storedName = Str::uuid() . '.' . $uploaded->getClientOriginalExtension();
        
        // Calculate SHA-256 hash before storing
        $sha256Hash = hash_file('sha256', $uploaded->getRealPath());

        $uploaded->storeAs('vault', $storedName, 'local');

        $vaultFile = $user->vaultFiles()->create([
            'original_name' => $uploaded->getClientOriginalName(),
            'stored_name'   => $storedName,
            'mime_type'     => $uploaded->getMimeType(),
            'size'          => $fileSize,
            'description'   => $request->description,
            'sha256_hash'   => $sha256Hash,
        ]);

        AuditLog::create([
            'vault_file_id' => $vaultFile->id,
            'accessed_by'   => $user->id,
            'action'        => 'UPLOAD',
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
        ]);

        return redirect()->route('vault.index')->with('success', 'File uploaded successfully to vault.');
    }

    public function download(Request $request, VaultFile $vaultFile)
    {
        if (!$request->hasValidSignature()) {
            abort(403, 'Invalid or expired download link.');
        }

        if ($vaultFile->is_admin_deleted) {
            abort(403, 'This file was deleted by an Administrator. Reason: ' . $vaultFile->admin_deletion_note);
        }

        $user = auth()->user();
        if ($vaultFile->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'You do not have permission to access this file.');
        }

        AuditLog::create([
            'vault_file_id' => $vaultFile->id,
            'accessed_by'   => auth()->id(),
            'action'        => 'DOWNLOAD',
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
        ]);

        $path = storage_path('app/private/vault/' . $vaultFile->stored_name);

        if (!file_exists($path)) {
            abort(404, 'File not found in storage.');
        }

        return response()->download($path, $vaultFile->original_name);
    }

    public function generateLink(Request $request, VaultFile $vaultFile)
    {
        if ($vaultFile->user_id !== auth()->id()) {
            abort(403);
        }

        if ($vaultFile->is_admin_deleted) {
            return back()->withErrors(['link' => 'Cannot generate download link for an admin-deleted file.']);
        }

        $duration = (int) $request->input('duration', 10);
        $duration = max(1, min(1440, $duration)); // Min 1 min, Max 24 hours

        $signedUrl = URL::temporarySignedRoute(
            'vault.download',
            now()->addMinutes($duration),
            ['vaultFile' => $vaultFile->id]
        );

        AuditLog::create([
            'vault_file_id' => $vaultFile->id,
            'accessed_by'   => auth()->id(),
            'action'        => 'GENERATE_LINK (' . $duration . ' min)',
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
        ]);

        return back()->with('signed_url', $signedUrl)->with('file_name', $vaultFile->original_name);
    }

    public function destroy(Request $request, VaultFile $vaultFile)
    {
        if ($vaultFile->user_id !== auth()->id()) {
            abort(403);
        }

        if ($vaultFile->is_admin_deleted) {
            return back()->withErrors(['delete' => 'File has already been deleted by an Administrator.']);
        }

        Storage::disk('local')->delete('vault/' . $vaultFile->stored_name);
        
        AuditLog::create([
            'vault_file_id' => $vaultFile->id,
            'accessed_by'   => auth()->id(),
            'action'        => 'DELETE (User)',
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
        ]);

        $vaultFile->delete();

        return redirect()->route('vault.index')->with('success', 'File permanently deleted from vault.');
    }

    public function logs(VaultFile $vaultFile)
    {
        if ($vaultFile->user_id !== auth()->id()) {
            abort(403);
        }

        $logs = $vaultFile->auditLogs()->with('user')->latest()->get();

        return view('vault.logs', compact('vaultFile', 'logs'));
    }
}
