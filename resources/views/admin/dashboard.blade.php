@extends('vault.layout')

@section('title', 'Admin Panel')

@push('styles')
<style>
    .admin-tabs {
        display: flex;
        gap: 4px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 0;
    }
    .tab-btn {
        background: none;
        border: none;
        color: var(--txt2);
        font-family: inherit;
        font-size: 0.85rem;
        padding: 10px 16px;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
        transition: all .2s;
    }
    .tab-btn:hover { color: var(--txt); }
    .tab-btn.active { color: var(--green); border-bottom-color: var(--green); font-weight: 600; }
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }
    .admin-card {
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        margin-bottom: 20px;
    }
    .admin-card-header {
        padding: 12px 20px;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
        font-size: 0.88rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .limit-form {
        display: flex;
        gap: 6px;
        align-items: center;
    }
    .limit-input {
        background: var(--bg3);
        border: 1px solid var(--border);
        color: var(--txt);
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 0.78rem;
        font-family: inherit;
        width: 100px;
        outline: none;
    }
    .limit-input:focus { border-color: var(--green); }
    .role-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .role-admin { background: rgba(210,153,34,.15); color: var(--yellow); border: 1px solid var(--yellow); }
    .role-user  { background: var(--bg3); color: var(--txt2); border: 1px solid var(--border); }
    .delete-trigger {
        background: none;
        border: 1px solid var(--border);
        color: var(--txt2);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.74rem;
        cursor: pointer;
        font-family: inherit;
        transition: all .2s;
    }
    .delete-trigger:hover { border-color: var(--red); color: var(--red); }
    .action-note { font-size: 0.72rem; color: var(--txt2); font-family: 'JetBrains Mono', monospace; }
    .log-action-badge {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 4px;
        font-size: 0.68rem;
        font-weight: 600;
        font-family: 'JetBrains Mono', monospace;
    }
    .la-UPLOAD       { background: rgba(63,185,80,.12);  color: var(--green);  }
    .la-DOWNLOAD     { background: rgba(88,166,255,.12); color: var(--blue);   }
    .la-GENERATE     { background: rgba(210,153,34,.12); color: var(--yellow); }
    .la-DELETE       { background: rgba(248,81,73,.12);  color: var(--red);    }
    .la-ADMIN        { background: rgba(248,81,73,.2);   color: var(--red);    border: 1px solid var(--red); }
    .la-LIMIT        { background: rgba(210,153,34,.2);  color: var(--yellow); }

    /* delete modal */
    .link-modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.65); z-index:100; align-items:center; justify-content:center; }
    .link-modal-overlay.active { display:flex; }
    .link-modal { background:var(--bg2); border:1px solid var(--border); border-radius:14px; padding:28px; width:420px; max-width:90vw; }
    .link-modal-title { font-weight:700; font-size:1rem; margin-bottom:6px; }
    .link-modal-sub { font-size:.8rem; color:var(--txt2); margin-bottom:18px; }
    .modal-actions { display:flex; gap:10px; margin-top:18px; justify-content:flex-end; }
    .search-input {
        background: var(--bg3); border: 1px solid var(--border);
        color: var(--txt); border-radius: 6px; padding: 5px 12px;
        font-size: 0.8rem; font-family: inherit; width: 200px;
        outline: none; transition: border-color .2s;
    }
    .search-input:focus { border-color: var(--green); }
    .search-input::placeholder { color: var(--txt2); }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Admin Panel</div>
        <div class="page-subtitle">Manage users, files, storage quotas, and inspect system audit trails.</div>
    </div>
</div>

{{-- TABS --}}
<div class="admin-tabs">
    <button class="tab-btn active" onclick="switchTab('users')">👥 Users ({{ $users->count() }})</button>
    <button class="tab-btn" onclick="switchTab('files')">📁 All Files ({{ $files->count() }})</button>
    <button class="tab-btn" onclick="switchTab('logs')">📋 Audit Trail ({{ $logs->count() }})</button>
</div>

{{-- TAB: USERS --}}
<div class="tab-panel active" id="tab-users">

    <div class="admin-card">
        <div class="admin-card-header">
            <span>⚙️ Global Storage Configuration</span>
        </div>
        <div style="padding: 20px; display: flex; flex-direction: column; gap: 24px;">

            {{-- SERVER STORAGE CAPACITY --}}
            <div>
                <label style="font-size:0.88rem; font-weight:600; color:var(--txt); margin-bottom:4px; display:block;">Server Storage Capacity</label>
                <div style="font-size:0.78rem; color:var(--txt2); margin-bottom:14px; line-height:1.5;">
                    This controls the <strong>total storage pool</strong> available across all users. Bounded by your host's detected disk space (up to <strong>{{ number_format($maxDiskMb) }} MB</strong>). You cannot lower this below the total allocated to users.
                    
                    <div style="margin-top: 8px; padding: 10px; background: rgba(255,255,255,0.03); border-left: 3px solid var(--green); border-radius: 0 4px 4px 0;">
                        <div style="margin-bottom: 4px; font-weight: 600; color: var(--txt);">📌 Hosting Environment Notes:</div>
                        <ul style="margin: 0; padding-left: 18px; color: var(--txt2); font-size: 0.75rem;">
                            <li style="margin-bottom: 3px;"><strong>VPS / Dedicated Server:</strong> The maximum value shown is highly accurate and reflects the actual physical partition size assigned to your server.</li>
                            <li><strong>Shared Hosting (cPanel, etc):</strong> The maximum value detected reflects the <i>entire</i> main server's physical hard drive, not your specific quota. You must manually set this limit to match the quota you purchased from your hosting provider to prevent account suspension.</li>
                        </ul>
                    </div>
                </div>

                @php
                    $allocColor = $allocatedPercent >= 90 ? 'var(--red)' : ($allocatedPercent >= 70 ? 'var(--yellow)' : 'var(--blue)');
                    $usedColor  = $usedPercent >= 90 ? 'var(--red)' : ($usedPercent >= 70 ? 'var(--yellow)' : 'var(--green)');
                @endphp

                {{-- DUAL PROGRESS BARS --}}
                <div style="display:flex; gap:32px; margin-bottom:16px; flex-wrap:wrap;">

                    {{-- Real Disk Usage --}}
                    <div style="flex:1; min-width:200px;">
                        <div style="display:flex; justify-content:space-between; font-size:0.78rem; color:var(--txt2); margin-bottom:6px;">
                            <span style="font-weight:600; color:var(--txt);">&#x1F4C0; Actual Disk Usage</span>
                            <span style="color:var(--txt);"><strong style="color:{{ $usedColor }}">{{ $totalUsedMb }} MB</strong> / {{ $serverTotalMb }} MB</span>
                        </div>
                        <div style="background:var(--bg3); border-radius:100px; height:10px; overflow:hidden; border:1px solid var(--border);">
                            <div style="width:{{ $usedPercent }}%; background:{{ $usedColor }}; height:100%; border-radius:100px; transition:width .3s;"></div>
                        </div>
                        <div style="font-size:0.72rem; color:var(--txt2); margin-top:4px;">{{ $usedPercent }}% of server capacity actually used by files</div>
                    </div>

                    {{-- Allocated Quota --}}
                    <div style="flex:1; min-width:200px;">
                        <div style="display:flex; justify-content:space-between; font-size:0.78rem; color:var(--txt2); margin-bottom:6px;">
                            <span style="font-weight:600; color:var(--txt);">&#x1F4CB; Allocated Quota</span>
                            <span style="color:var(--txt);"><strong style="color:{{ $allocColor }}">{{ $totalAllocatedMb }} MB</strong> / {{ $serverTotalMb }} MB</span>
                        </div>
                        <div style="background:var(--bg3); border-radius:100px; height:10px; overflow:hidden; border:1px solid var(--border);">
                            <div style="width:{{ $allocatedPercent }}%; background:{{ $allocColor }}; height:100%; border-radius:100px; transition:width .3s;"></div>
                        </div>
                        <div style="font-size:0.72rem; color:var(--txt2); margin-top:4px;">{{ $allocatedPercent }}% of server capacity allocated as user limits</div>
                    </div>

                </div>


                <form method="POST" action="{{ route('admin.update_global_server_storage') }}" style="display:flex; gap:10px; align-items:center;">
                    @csrf @method('PUT')
                    <input type="number" name="global_total_server_storage_mb" class="search-input" value="{{ $serverTotalMb }}" min="20" max="{{ $maxDiskMb }}" style="width:90px;" required>
                    <span style="font-size:0.8rem; color:var(--txt2); font-weight:600;">MB (max {{ number_format($maxDiskMb) }} MB)</span>
                    <button type="submit" class="btn btn-secondary btn-sm">Set Server Total</button>
                </form>
            </div>

            <div style="border-top: 1px solid var(--border);"></div>

            {{-- MAX FILE UPLOAD SIZE --}}
            <div>
                <label style="font-size:0.88rem; font-weight:600; color:var(--txt); margin-bottom:4px; display:block;">Max File Upload Size Per Upload</label>
                <div style="font-size:0.78rem; color:var(--txt2); margin-bottom:12px; line-height:1.5;">
                    Limits the size of any single file that can be uploaded by any user. Bounded by php.ini limits (max <strong>{{ $maxUploadMb }} MB</strong>).
                    <br><span style="color:var(--yellow); font-size:0.75rem;">💡 To increase this absolute maximum, you must edit <code>upload_max_filesize</code> and <code>post_max_size</code> in your server's <code>php.ini</code> configuration.</span>
                </div>
                <form method="POST" action="{{ route('admin.update_global_limit') }}" style="display:flex; gap:10px; align-items:center;">
                    @csrf @method('PUT')
                    <input type="number" name="global_max_upload_mb" class="search-input" value="{{ $globalLimit }}" min="1" max="{{ $maxUploadMb }}" style="width:90px;" required>
                    <span style="font-size:0.8rem; color:var(--txt2); font-weight:600;">MB (max {{ $maxUploadMb }} MB)</span>
                    <button type="submit" class="btn btn-primary btn-sm">Save Upload Limit</button>
                </form>
            </div>

        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <span>👤 User Management</span>
            <input type="text" class="search-input" placeholder="Search email/name..." oninput="filterTable('user-table', this.value)">
        </div>
        <div class="table-wrap">
            <table id="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Files</th>
                        <th>Storage Limit</th>
                        <th>Joined</th>
                        <th>Update Limit</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr data-search="{{ strtolower($user->name . ' ' . $user->email) }}">
                        <td class="mono" style="color:var(--txt2);">#{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td style="font-size:.82rem; color:var(--txt2);">{{ $user->email }}</td>
                        <td><span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span></td>
                        <td class="mono">{{ $user->vault_files_count }}</td>
                        <td style="font-size:.8rem;">
                            @php
                                $fmt = function($b){ if($b>=1073741824) return number_format($b/1073741824,2).' GB'; if($b>=1048576) return number_format($b/1048576,1).' MB'; return number_format($b/1024,1).' KB'; };
                                $used = $user->vaultFiles()->sum('size');
                            @endphp
                            {{ $fmt($used) }} / <strong>{{ $fmt($user->storage_limit) }}</strong>
                        </td>
                        <td style="font-size:.78rem; color:var(--txt2);">{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.update_storage_limit', $user) }}" class="limit-form">
                                @csrf @method('PUT')
                                <input type="number" name="storage_limit_mb" class="limit-input"
                                    value="{{ round($user->storage_limit / 1048576) }}" min="1" max="{{ $maxDiskMb }}"
                                    placeholder="MB" title="Enter storage limit in Megabytes (MB). e.g. 1024 MB = 1 GB">
                                <span style="font-size:.75rem;color:var(--txt2);font-weight:600;">MB</span>
                                <button type="submit" class="btn btn-secondary btn-sm">Set</button>
                            </form>
                        </td>
                        <td>
                            @php $isProtected = $user->role === 'admin'; @endphp
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <a href="{{ route('admin.user_logs', $user) }}" class="btn btn-secondary btn-sm" title="View logs for this user">📄 Logs</a>
                                <form method="POST" action="{{ route('admin.logs.clear_user', $user) }}" onsubmit="return confirm('Clear all logs for {{ addslashes($user->name) }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background:rgba(248,81,73,.1);color:var(--red);border:1px solid rgba(248,81,73,.3);" title="Clear logs for this user">🗑 Clear Logs</button>
                                </form>
                                @if(!$isProtected)
                                <button class="delete-trigger"
                                    onclick="openDeleteUserModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}')">Delete</button>
                                @else
                                <span style="font-size:.72rem;color:var(--txt2);" title="Protected demo account">Protected</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- TAB: FILES --}}
<div class="tab-panel" id="tab-files">
    <div class="admin-card">
        <div class="admin-card-header">
            <span>🗄️ Vault Files</span>
            <input type="text" class="search-input" placeholder="Search filename..." oninput="filterTable('files-table', this.value)">
        </div>
        <div class="table-wrap">
            <table id="files-table">
                <thead>
                    <tr>
                        <th>File Name</th>
                        <th>Owner</th>
                        <th>Size</th>
                        <th>SHA-256</th>
                        <th>Status</th>
                        <th>Uploaded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($files as $file)
                    <tr data-search="{{ strtolower($file->original_name . ' ' . ($file->user->name ?? '')) }}"
                        style="{{ $file->is_admin_deleted ? 'opacity:.5;' : '' }}">
                        <td>
                            <span class="mono" style="font-size:.82rem;">{{ $file->original_name }}</span>
                            @if($file->description)
                            <div class="action-note">{{ $file->description }}</div>
                            @endif
                        </td>
                        <td style="font-size:.82rem;">
                            {{ $file->user->name ?? 'Deleted' }}
                            <div class="action-note">{{ $file->user->email ?? '—' }}</div>
                        </td>
                        <td><span class="badge badge-blue">{{ $file->formatted_size }}</span></td>
                        <td>
                            @if($file->sha256_hash)
                            <span class="mono" style="font-size:.66rem;color:var(--txt2);" title="{{ $file->sha256_hash }}">
                                {{ substr($file->sha256_hash, 0, 12) }}…
                            </span>
                            @else
                            <span style="color:var(--txt2);font-size:.76rem;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($file->is_admin_deleted)
                            <span style="font-size:.72rem;color:var(--red);">Deleted by Admin</span>
                            <div class="action-note" style="color:var(--txt2);">{{ $file->admin_deletion_note }}</div>
                            @else
                            <span style="font-size:.72rem;color:var(--green);">Active</span>
                            @endif
                        </td>
                        <td style="font-size:.78rem;color:var(--txt2);">{{ $file->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            @if(!$file->is_admin_deleted)
                            <button class="delete-trigger"
                                onclick="openDeleteModal({{ $file->id }}, '{{ addslashes($file->original_name) }}')">
                                Delete
                            </button>
                            @else
                            <span style="font-size:.72rem;color:var(--txt2);">Already deleted</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- TAB: LOGS --}}
<div class="tab-panel" id="tab-logs">
    <div class="admin-card">
        <div class="admin-card-header">
            <span>🌐 Global Audit Trail (Last 100 entries)</span>
            <form method="POST" action="{{ route('admin.logs.clear_all') }}" onsubmit="return confirm('This will permanently delete ALL audit log entries. Are you sure?');">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm" style="background:rgba(248,81,73,.12);color:var(--red);border:1px solid rgba(248,81,73,.3);font-size:0.78rem;">🗑 Clear All Logs</button>
            </form>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Action</th>
                        <th>File</th>
                        <th>User</th>
                        <th>IP Address</th>
                        <th>User Agent</th>
                        <th>Del</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    @php
                        $a = $log->action;
                        if (str_starts_with($a, 'ADMIN_DELETE')) $cls = 'la-ADMIN';
                        elseif (str_starts_with($a, 'LOGS_CLEARED')) $cls = 'la-ADMIN';
                        elseif (str_starts_with($a, 'UPLOAD'))     $cls = 'la-UPLOAD';
                        elseif (str_starts_with($a, 'DOWNLOAD'))   $cls = 'la-DOWNLOAD';
                        elseif (str_starts_with($a, 'GENERATE'))   $cls = 'la-GENERATE';
                        elseif (str_starts_with($a, 'DELETE'))     $cls = 'la-DELETE';
                        elseif (str_starts_with($a, 'LIMIT'))      $cls = 'la-LIMIT';
                        elseif (str_starts_with($a, 'GLOBAL'))     $cls = 'la-LIMIT';
                        else $cls = '';
                    @endphp
                    <tr>
                        <td style="font-size:.75rem;color:var(--txt2);white-space:nowrap;">
                            {{ $log->created_at->format('d M Y H:i:s') }}
                        </td>
                        <td><span class="log-action-badge {{ $cls }}">{{ $a }}</span></td>
                        <td style="font-size:.78rem;">
                            {{ $log->vaultFile ? $log->vaultFile->original_name : '—' }}
                        </td>
                        <td style="font-size:.78rem;">
                            {{ $log->user->name ?? '—' }}
                            <div class="action-note">{{ $log->user->email ?? '' }}</div>
                        </td>
                        <td class="mono" style="font-size:.76rem;">{{ $log->ip_address ?? '—' }}</td>
                        <td style="font-size:.7rem;color:var(--txt2);max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"
                            title="{{ $log->user_agent }}">
                            {{ $log->user_agent ? Str::limit($log->user_agent, 35) : '—' }}
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.logs.clear_single', $log) }}" onsubmit="return confirm('Delete this log entry?');">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:none;border:none;color:var(--txt2);cursor:pointer;font-size:0.85rem;padding:2px 6px;" title="Delete this log entry">×</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="empty-state" style="padding:30px;text-align:center;color:var(--txt2);">No logs recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ADMIN DELETE FILE MODAL --}}
<div class="link-modal-overlay" id="admin-delete-modal">
    <div class="link-modal">
        <div class="link-modal-title" style="color:var(--red);">Delete File (Admin)</div>
        <div class="link-modal-sub" id="admin-modal-filename">—</div>
        <form id="admin-delete-form" method="POST">
            @csrf @method('DELETE')
            <div class="form-group">
                <label>Deletion Reason / Note <span style="color:var(--red)">*</span></label>
                <input type="text" name="admin_deletion_note" placeholder="e.g. File violates terms of service." required>
                <div style="font-size:.72rem;color:var(--txt2);margin-top:4px;">The user will see this note in their dashboard.</div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete File</button>
            </div>
        </form>
    </div>
</div>

{{-- ADMIN DELETE USER MODAL --}}
<div class="link-modal-overlay" id="admin-delete-user-modal">
    <div class="link-modal">
        <div class="link-modal-title" style="color:var(--red);">Delete User (Admin)</div>
        <div class="link-modal-sub" id="admin-user-modal-name">—</div>
        <div style="font-size:.8rem;color:var(--txt2);margin-bottom:16px;">
            This user account and <strong>all their vault files</strong> will be permanently removed from the server. This action cannot be undone.
        </div>
        <form id="admin-delete-user-form" method="POST">
            @csrf @method('DELETE')
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteUserModal()">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete User Permanently</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// TABS
function switchTab(name) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelector('[onclick="switchTab(\'' + name + '\')"]').classList.add('active');
    document.getElementById('tab-' + name).classList.add('active');
}

// TABLE SEARCH
function filterTable(tableId, q) {
    const lq = q.toLowerCase();
    document.querySelectorAll('#' + tableId + ' tbody tr').forEach(row => {
        row.style.display = (row.dataset.search || '').includes(lq) ? '' : 'none';
    });
}

// DELETE FILE MODAL
function openDeleteModal(id, name) {
    document.getElementById('admin-modal-filename').textContent = name;
    document.getElementById('admin-delete-form').action = '/admin/files/' + id;
    document.getElementById('admin-delete-modal').classList.add('active');
}
function closeDeleteModal() {
    document.getElementById('admin-delete-modal').classList.remove('active');
}
document.getElementById('admin-delete-modal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

// DELETE USER MODAL
function openDeleteUserModal(id, name, email) {
    document.getElementById('admin-user-modal-name').textContent = name + ' (' + email + ')';
    document.getElementById('admin-delete-user-form').action = '/admin/users/' + id;
    document.getElementById('admin-delete-user-modal').classList.add('active');
}
function closeDeleteUserModal() {
    document.getElementById('admin-delete-user-modal').classList.remove('active');
}
document.getElementById('admin-delete-user-modal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteUserModal();
});
</script>
@endpush
@endsection
