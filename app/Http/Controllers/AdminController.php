<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\VaultFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Calculate dynamic server capacity limit
        $maxDiskMb = function_exists('disk_total_space') ? (int)round(disk_total_space(storage_path()) / 1048576) : 512000;

        // Calculate PHP max upload limit
        $parseIni = function ($val) {
            $val = trim($val);
            if (empty($val)) return 0;
            $last = strtolower($val[strlen($val)-1]);
            $intVal = (int)$val;
            switch($last) {
                case 'g': $intVal *= 1024; break;
                case 'm': break;
                case 'k': $intVal = (int)round($intVal / 1024); break;
            }
            return $intVal;
        };
        $uploadMax = $parseIni(ini_get('upload_max_filesize'));
        $postMax   = $parseIni(ini_get('post_max_size'));
        $maxUploadMb = ($uploadMax > 0 && $postMax > 0) ? min($uploadMax, $postMax) : 100;

        $users = User::withCount('vaultFiles')->get();
        $files = VaultFile::with('user')->get();
        $logs = AuditLog::with(['vaultFile', 'user'])->latest()->limit(100)->get();

        $admin = User::where('email', 'admin@vault.com')->first();
        // Cap database limits with physical host limits
        $globalLimit       = min($admin ? $admin->global_max_upload_mb : 5, $maxUploadMb);
        $serverTotalMb     = min($admin ? $admin->global_total_server_storage_mb : 500, $maxDiskMb);
        $serverTotalBytes  = $serverTotalMb * 1048576;

        // Allocated quota (sum of all storage_limit columns)
        $totalAllocatedBytes = User::sum('storage_limit');
        $totalAllocatedMb    = round($totalAllocatedBytes / 1048576, 1);
        $allocatedPercent    = $serverTotalMb > 0 ? min(100, round(($totalAllocatedMb / $serverTotalMb) * 100)) : 100;

        // Real actual usage (sum of all active vault file sizes)
        $totalUsedBytes   = VaultFile::where('is_admin_deleted', false)->sum('size');
        $totalUsedMb      = round($totalUsedBytes / 1048576, 2);
        $usedPercent      = $serverTotalMb > 0 ? min(100, round(($totalUsedMb / $serverTotalMb) * 100, 1)) : 100;

        return view('admin.dashboard', compact(
            'users', 'files', 'logs',
            'globalLimit', 'serverTotalMb',
            'totalAllocatedMb', 'allocatedPercent',
            'totalUsedMb', 'usedPercent',
            'maxDiskMb', 'maxUploadMb'
        ));
    }

    public function updateStorageLimit(Request $request, User $user)
    {
        $maxDiskMb = function_exists('disk_total_space') ? (int)round(disk_total_space(storage_path()) / 1048576) : 512000;

        $request->validate([
            'storage_limit_mb' => 'required|integer|min:1|max:' . $maxDiskMb,
        ]);

        $newBytes = (int) $request->storage_limit_mb * 1048576;
        $currentBytes = (int) $user->storage_limit;

        // Only run quota check if the admin is INCREASING the limit
        if ($newBytes > $currentBytes) {
            $admin = User::where('email', 'admin@vault.com')->first();
            $serverTotalBytes = ($admin ? $admin->global_total_server_storage_mb : 500) * 1048576;
            $totalAllocated   = User::sum('storage_limit');

            // Calculate what the new total would be if this change is applied
            $newTotal = ($totalAllocated - $currentBytes) + $newBytes;

            if ($newTotal > $serverTotalBytes) {
                $availableMb = round(($serverTotalBytes - $totalAllocated + $currentBytes) / 1048576, 1);
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Cannot set this limit. Only ' . $availableMb . 'MB of server capacity is available for reallocation. Reduce another user\'s limit first or lower the server total.');
            }
        }

        $user->storage_limit = $newBytes;
        $user->save();

        AuditLog::create([
            'vault_file_id' => null,
            'accessed_by'   => auth()->id(),
            'action'        => 'LIMIT_CHANGE: ' . $user->email . ' to ' . $request->storage_limit_mb . ' MB',
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Storage limit for ' . $user->name . ' updated to ' . $request->storage_limit_mb . ' MB.');
    }

    public function updateGlobalUploadLimit(Request $request)
    {
        $parseIni = function ($val) {
            $val = trim($val);
            if (empty($val)) return 0;
            $last = strtolower($val[strlen($val)-1]);
            $intVal = (int)$val;
            switch($last) {
                case 'g': $intVal *= 1024; break;
                case 'm': break;
                case 'k': $intVal = (int)round($intVal / 1024); break;
            }
            return $intVal;
        };
        $uploadMax = $parseIni(ini_get('upload_max_filesize'));
        $postMax   = $parseIni(ini_get('post_max_size'));
        $maxUploadMb = ($uploadMax > 0 && $postMax > 0) ? min($uploadMax, $postMax) : 100;

        $request->validate([
            'global_max_upload_mb' => 'required|integer|min:1|max:' . $maxUploadMb,
        ]);

        $admin = User::where('email', 'admin@vault.com')->first();
        if ($admin) {
            $admin->global_max_upload_mb = $request->global_max_upload_mb;
            $admin->save();

            AuditLog::create([
                'vault_file_id' => null,
                'accessed_by'   => auth()->id(),
                'action'        => 'GLOBAL_LIMIT_CHANGE: Set max upload per file to ' . $request->global_max_upload_mb . ' MB',
                'ip_address'    => $request->ip(),
                'user_agent'    => $request->userAgent(),
            ]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Global max upload limit updated to ' . $request->global_max_upload_mb . ' MB.');
    }

    public function updateGlobalServerStorage(Request $request)
    {
        $maxDiskMb = function_exists('disk_total_space') ? (int)round(disk_total_space(storage_path()) / 1048576) : 512000;

        $request->validate([
            'global_total_server_storage_mb' => 'required|integer|min:20|max:' . $maxDiskMb,
        ]);

        $newTotalMb    = (int) $request->global_total_server_storage_mb;
        $newTotalBytes = $newTotalMb * 1048576;

        // Guard: cannot set server total lower than what's already allocated
        $totalAllocated = User::sum('storage_limit');
        if ($newTotalBytes < $totalAllocated) {
            $allocatedMb = round($totalAllocated / 1048576, 1);
            return redirect()->route('admin.dashboard')
                ->with('error', 'Cannot reduce server storage to ' . $newTotalMb . 'MB. Currently ' . $allocatedMb . 'MB is already allocated to users. Reduce user limits first.');
        }

        $admin = User::where('email', 'admin@vault.com')->first();
        if ($admin) {
            $admin->global_total_server_storage_mb = $newTotalMb;
            $admin->save();

            AuditLog::create([
                'vault_file_id' => null,
                'accessed_by'   => auth()->id(),
                'action'        => 'GLOBAL_SERVER_STORAGE_CHANGE: Set total server to ' . $newTotalMb . ' MB',
                'ip_address'    => $request->ip(),
                'user_agent'    => $request->userAgent(),
            ]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Global server storage capacity updated to ' . $newTotalMb . ' MB.');
    }

    public function deleteFile(Request $request, VaultFile $file)
    {
        $request->validate([
            'admin_deletion_note' => 'required|string|max:255',
        ]);

        // Delete physical file
        if (Storage::disk('local')->exists('vault/' . $file->stored_name)) {
            Storage::disk('local')->delete('vault/' . $file->stored_name);
        }

        // Mark as deleted by admin
        $file->is_admin_deleted = true;
        $file->admin_deletion_note = $request->admin_deletion_note;
        $file->save();

        // Log deletion
        AuditLog::create([
            'vault_file_id' => $file->id,
            'accessed_by' => auth()->id(),
            'action' => 'ADMIN_DELETE',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'File deleted successfully.');
    }

    public function deleteUser(Request $request, User $user)
    {
        // Protection: Admin cannot delete another admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Cannot delete administrator accounts.');
        }

        $userName = $user->name;
        $userEmail = $user->email;

        // Log action before deletion
        AuditLog::create([
            'vault_file_id' => null,
            'accessed_by' => auth()->id(),
            'action' => 'ADMIN_DELETE_USER: ' . $userEmail,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Delete user (model event deletes files automatically)
        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'User ' . $userName . ' (' . $userEmail . ') and all associated vault files have been deleted.');
    }

    /**
     * View audit logs for a specific user.
     */
    public function userLogs(User $user)
    {
        $logs = AuditLog::with(['vaultFile'])
            ->where('accessed_by', $user->id)
            ->latest()
            ->get();

        return view('admin.user_logs', compact('user', 'logs'));
    }

    /**
     * Clear ALL audit logs across the entire system.
     */
    public function clearAllLogs(Request $request)
    {
        $count = AuditLog::count();
        AuditLog::truncate();

        // Write a single record noting who cleared the logs
        AuditLog::create([
            'vault_file_id' => null,
            'accessed_by'   => auth()->id(),
            'action'        => 'LOGS_CLEARED_ALL: ' . $count . ' entries removed by admin',
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', $count . ' audit log entries have been cleared.');
    }

    /**
     * Clear all audit logs for a specific user.
     */
    public function clearUserLogs(Request $request, User $user)
    {
        $count = AuditLog::where('accessed_by', $user->id)->count();
        AuditLog::where('accessed_by', $user->id)->delete();

        AuditLog::create([
            'vault_file_id' => null,
            'accessed_by'   => auth()->id(),
            'action'        => 'LOGS_CLEARED_USER: ' . $count . ' entries for ' . $user->email . ' removed by admin',
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Cleared ' . $count . ' log entries for ' . $user->name . '.');
    }

    /**
     * Delete a single audit log entry.
     */
    public function clearSingleLog(Request $request, AuditLog $log)
    {
        $logInfo = $log->action;
        $log->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Log entry deleted: ' . $logInfo);
    }
}
