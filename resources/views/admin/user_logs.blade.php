@extends('vault.layout')

@section('title', 'User Logs — ' . $user->name)

@push('styles')
<style>
    .log-action-badge {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 4px;
        font-size: 0.68rem;
        font-weight: 600;
        font-family: 'JetBrains Mono', monospace;
    }
    .la-UPLOAD   { background: rgba(63,185,80,.12);  color: var(--green);  }
    .la-DOWNLOAD { background: rgba(88,166,255,.12); color: var(--blue);   }
    .la-GENERATE { background: rgba(210,153,34,.12); color: var(--yellow); }
    .la-DELETE   { background: rgba(248,81,73,.12);  color: var(--red);    }
    .la-ADMIN    { background: rgba(248,81,73,.2);   color: var(--red);    border: 1px solid var(--red); }
    .la-LIMIT    { background: rgba(210,153,34,.2);  color: var(--yellow); }
    .action-note { font-size: 0.72rem; color: var(--txt2); font-family: 'JetBrains Mono', monospace; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm" style="margin-bottom:12px;">&larr; Back to Admin Panel</a>
        <div class="page-title">Audit Logs &mdash; {{ $user->name }}</div>
        <div class="page-subtitle">{{ $user->email }} &bull; All {{ $logs->count() }} log entries for this user</div>
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
        <form method="POST" action="{{ route('admin.logs.clear_user', $user) }}"
              onsubmit="return confirm('Clear ALL logs for {{ addslashes($user->name) }}? This cannot be undone.');">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑 Clear All Logs for this User</button>
        </form>
    </div>
</div>

<div class="card" style="overflow:hidden;">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Action</th>
                    <th>File</th>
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
                    <td class="mono" style="font-size:.76rem;">{{ $log->ip_address ?? '—' }}</td>
                    <td style="font-size:.7rem;color:var(--txt2);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"
                        title="{{ $log->user_agent }}">
                        {{ $log->user_agent ? Str::limit($log->user_agent, 45) : '—' }}
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.logs.clear_single', $log) }}"
                              onsubmit="return confirm('Delete this log entry?');">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="background:none;border:none;color:var(--txt2);cursor:pointer;font-size:0.9rem;padding:2px 6px;"
                                title="Delete this log entry">&times;</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding:30px;text-align:center;color:var(--txt2);">
                        No log entries found for this user.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
