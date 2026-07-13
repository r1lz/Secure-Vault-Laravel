<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // --- SERVER STORAGE QUOTA CHECK ---
        // New users are granted 1GB by default.
        $newUserLimitBytes = 1024 * 1048576; // 1GB in bytes

        // Get the admin account which stores the global server storage setting.
        $admin = User::where('email', 'admin@vault.com')->first();
        $serverTotalMb    = $admin ? $admin->global_total_server_storage_mb : 10240; // 10GB default
        $serverTotalBytes = $serverTotalMb * 1048576;

        // Sum up all currently allocated storage limits across all users.
        $totalAllocated = User::sum('storage_limit');

        // Reject registration if adding 1GB for this new user would exceed the server's capacity.
        if (($totalAllocated + $newUserLimitBytes) > $serverTotalBytes) {
            throw ValidationException::withMessages([
                'email' => 'Server storage limit has been reached. New registrations are temporarily unavailable. Please contact the administrator.',
            ]);
        }
        // --- END QUOTA CHECK ---

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'storage_limit' => $newUserLimitBytes, // 20MB default
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('vault.index'));
    }
}
