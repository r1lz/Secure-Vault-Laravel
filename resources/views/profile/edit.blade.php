@extends('vault.layout')

@section('title', 'Edit Profile')

@push('styles')
<style>
    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .profile-card {
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .profile-card-header {
        padding: 14px 20px;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
        font-size: 0.88rem;
    }
    .profile-card-body { padding: 20px; }
    .profile-card-footer {
        padding: 14px 20px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        align-items: center;
    }
    .danger-zone {
        grid-column: 1 / -1;
        background: var(--red-dim);
        border: 1px solid var(--red);
    }
    .danger-zone .profile-card-header { color: var(--red); border-bottom-color: rgba(248,81,73,.3); }
    .danger-zone-body { padding: 20px; display: flex; justify-content: space-between; align-items: center; gap: 20px; }
    .danger-desc { font-size: 0.85rem; color: var(--txt2); }
    .status-msg { font-size: 0.78rem; color: var(--green); }
    @media (max-width: 650px) {
        .profile-grid { grid-template-columns: 1fr; }
        .danger-zone { grid-column: 1; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">⚙️ Profile Settings</div>
        <div class="page-subtitle">Manage your account details and security settings.</div>
    </div>
</div>

<div class="profile-grid">

    {{-- PROFILE INFO --}}
    <div class="profile-card">
        <div class="profile-card-header">Profile Information</div>
        <div class="profile-card-body">
            <form id="form-info" method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PATCH')
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
            </form>
        </div>
        <div class="profile-card-footer">
            @if(session('status') === 'profile-updated')
            <span class="status-msg">Saved</span>
            @endif
            <button type="submit" form="form-info" class="btn btn-primary btn-sm">Save Changes</button>
        </div>
    </div>

    {{-- PASSWORD --}}
    <div class="profile-card">
        <div class="profile-card-header">🔒 Update Password</div>
        <div class="profile-card-body">
            <form id="form-pwd" method="POST" action="{{ route('password.update') }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input id="current_password" type="password" name="current_password" autocomplete="current-password" placeholder="••••••••">
                    @error('current_password', 'updatePassword')
                    <div style="color:var(--red);font-size:.76rem;margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" placeholder="Min. 8 characters">
                    @error('password', 'updatePassword')
                    <div style="color:var(--red);font-size:.76rem;margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="••••••••">
                </div>
            </form>
        </div>
        <div class="profile-card-footer">
            @if(session('status') === 'password-updated')
            <span class="status-msg">Password updated</span>
            @endif
            <button type="submit" form="form-pwd" class="btn btn-primary btn-sm">Update Password</button>
        </div>
    </div>

    {{-- ACCOUNT OVERVIEW --}}
    <div class="profile-card" style="grid-column: 1 / -1;">
        <div class="profile-card-header">Account Overview</div>
        <div class="profile-card-body">
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
                <div>
                    <div style="font-size:.72rem;color:var(--txt2);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">Role</div>
                    <div style="font-weight:600;">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
                <div>
                    @php
                        $totalUsed = auth()->user()->vaultFiles()->sum('size');
                        $limit = auth()->user()->storage_limit;
                        $pct = $limit > 0 ? round(($totalUsed/$limit)*100,1) : 0;
                        $fmt = function($b){ if($b>=1073741824) return number_format($b/1073741824,2).' GB'; if($b>=1048576) return number_format($b/1048576,1).' MB'; if($b>=1024) return number_format($b/1024,1).' KB'; return $b.' B'; };
                    @endphp
                    <div style="font-size:.72rem;color:var(--txt2);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">Storage Used</div>
                    <div style="font-weight:600;">{{ $fmt($totalUsed) }} <span style="font-weight:400;color:var(--txt2);">/ {{ $fmt($limit) }}</span></div>
                    <div style="background:var(--bg3);border-radius:99px;height:5px;margin-top:6px;">
                        <div style="height:100%;border-radius:99px;background:var(--green);width:{{ min($pct,100) }}%;"></div>
                    </div>
                </div>
                <div>
                    <div style="font-size:.72rem;color:var(--txt2);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">Joined Date</div>
                    <div style="font-weight:600;">{{ auth()->user()->created_at->format('d M Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- DANGER ZONE --}}
    <div class="profile-card danger-zone">
        <div class="profile-card-header">⚠️ Danger Zone</div>
        <div class="danger-zone-body">
            <div>
                <div style="font-weight:600;margin-bottom:4px;">Permanently Delete Account</div>
                <div class="danger-desc">All files in your vault will be permanently removed from the server. This action cannot be undone.</div>
            </div>
            <button onclick="document.getElementById('delete-modal').classList.add('active')"
                class="btn btn-danger btn-sm" style="white-space:nowrap;">Delete Account</button>
        </div>
    </div>
</div>

{{-- DELETE ACCOUNT MODAL --}}
<div class="link-modal-overlay" id="delete-modal">
    <div class="link-modal">
        <div class="link-modal-title" style="color:var(--red);">Delete Account Confirmation</div>
        <div class="link-modal-sub">This action is permanent. All your vault files will be erased from the server.</div>
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf @method('DELETE')
            <div class="form-group">
                <label for="del-password">Enter your password to confirm</label>
                <input id="del-password" type="password" name="password" placeholder="••••••••">
                @error('password', 'userDeletion')
                <div style="color:var(--red);font-size:.76rem;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('delete-modal').classList.remove('active')">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete Account Permanently</button>
            </div>
        </form>
    </div>
</div>
@endsection
