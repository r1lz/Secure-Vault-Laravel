@extends('vault.layout')

@section('title', 'Access Log — ' . $vaultFile->original_name)

@push('styles')
<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--txt2);
        text-decoration: none;
        font-size: 0.875rem;
        margin-bottom: 20px;
        transition: color .2s;
    }

    .back-link:hover { color: var(--txt); }

    .log-meta {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
</style>
@endpush

@section('content')

<a href="{{ route('vault.index') }}" class="back-link">Back to Vault</a>

<div class="page-header">
    <div>
        <div class="page-title">Access Logs</div>
        <div class="page-subtitle mono">{{ $vaultFile->original_name }}</div>
    </div>
</div>

<div class="log-meta">
    <span class="badge badge-blue">{{ $logs->count() }} log entries</span>
    <span class="badge badge-green">Uploaded {{ $vaultFile->created_at->format('d M Y') }}</span>
    <span class="badge badge-blue">{{ $vaultFile->formatted_size }}</span>
</div>

<div class="files-panel">
    @if($logs->isEmpty())
        <div class="empty-state">
            <h3>No activity recorded yet</h3>
            <p>Activity logs will appear when links are generated or downloads occur.</p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Action</th>
                        <th>User</th>
                        <th>IP Address</th>
                        <th>Device / User Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td style="color: var(--txt2); font-size: 0.82rem;">
                            {{ $log->created_at->format('d M Y, H:i:s') }}
                        </td>
                        <td>
                            <span class="badge badge-green">{{ $log->action }}</span>
                        </td>
                        <td>{{ $log->user->name }}</td>
                        <td class="mono">{{ $log->ip_address ?? '—' }}</td>
                        <td style="color: var(--txt2); font-size: 0.78rem; max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $log->user_agent ?? '—' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
