@extends('vault.layout')

@section('title', 'Vault Dashboard')

@push('styles')
<style>
    /* STATS */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 18px 20px;
    }
    .stat-label {
        font-size: 0.72rem;
        color: var(--txt2);
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-bottom: 6px;
    }
    .stat-value {
        font-size: 1.55rem;
        font-weight: 800;
        color: var(--txt);
    }
    .stat-sub { font-size: 0.76rem; color: var(--txt2); margin-top: 2px; }

    /* STORAGE BAR */
    .storage-panel {
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 18px 20px;
        margin-bottom: 24px;
    }
    .storage-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        font-size: 0.82rem;
        color: var(--txt2);
    }
    .storage-header strong { color: var(--txt); }
    .storage-bar-bg {
        background: var(--bg3);
        border-radius: 99px;
        height: 8px;
        overflow: hidden;
        margin-bottom: 10px;
    }
    .storage-bar-fill {
        height: 100%;
        border-radius: 99px;
        background: linear-gradient(90deg, var(--green), #2ea043);
        transition: width .5s ease;
    }
    .storage-bar-fill.warning { background: linear-gradient(90deg, var(--yellow), #b08800); }
    .storage-bar-fill.danger  { background: linear-gradient(90deg, var(--red), #c0392b); }
    .storage-types {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }
    .storage-type-badge {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.74rem;
        color: var(--txt2);
    }
    .storage-type-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
    }

    /* UPLOAD PANEL */
    .upload-panel {
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        margin-bottom: 24px;
        overflow: hidden;
    }
    .upload-panel-header {
        padding: 12px 20px;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
        font-size: 0.88rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .upload-panel-body { padding: 20px; }

    /* DRAG & DROP ZONE */
    .drop-zone {
        border: 2px dashed var(--border);
        border-radius: 10px;
        padding: 28px 20px;
        text-align: center;
        transition: all .25s;
        cursor: pointer;
        margin-bottom: 14px;
        position: relative;
    }
    .drop-zone:hover, .drop-zone.drag-over {
        border-color: var(--green);
        background: var(--green-dim);
    }
    .drop-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    .drop-zone-text { color: var(--txt2); font-size: 0.85rem; }
    .drop-zone-text strong { color: var(--green); }
    .drop-zone-file-name {
        margin-top: 8px;
        font-size: 0.8rem;
        color: var(--green);
        font-family: 'JetBrains Mono', monospace;
    }
    .allowed-types {
        font-size: 0.72rem;
        color: var(--txt2);
        margin-top: 6px;
    }
    .upload-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        align-items: end;
    }

    /* FILES PANEL */
    .files-panel {
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .files-panel-header {
        padding: 12px 20px;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
        font-size: 0.88rem;
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: space-between;
    }
    .search-input {
        background: var(--bg3);
        border: 1px solid var(--border);
        color: var(--txt);
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 0.8rem;
        font-family: inherit;
        width: 200px;
        outline: none;
        transition: border-color .2s;
    }
    .search-input:focus { border-color: var(--green); }
    .search-input::placeholder { color: var(--txt2); }
    .file-actions { display: flex; gap: 6px; align-items: center; }

    /* LINK MODAL */
    .link-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.65);
        z-index: 100;
        align-items: center;
        justify-content: center;
    }
    .link-modal-overlay.active { display: flex; }
    .link-modal {
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 28px;
        width: 420px;
        max-width: 90vw;
    }
    .link-modal-title {
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 6px;
    }
    .link-modal-sub {
        font-size: 0.8rem;
        color: var(--txt2);
        margin-bottom: 18px;
    }
    .duration-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        margin-bottom: 12px;
    }
    .dur-btn {
        background: var(--bg3);
        border: 1px solid var(--border);
        color: var(--txt2);
        border-radius: 6px;
        padding: 8px 4px;
        font-size: 0.78rem;
        cursor: pointer;
        font-family: inherit;
        transition: all .2s;
        text-align: center;
    }
    .dur-btn:hover, .dur-btn.active {
        border-color: var(--green);
        color: var(--green);
        background: var(--green-dim);
    }
    .modal-actions { display: flex; gap: 10px; margin-top: 18px; justify-content: flex-end; }

    /* URL BOX */
    .url-box {
        background: var(--green-dim);
        border: 1px solid var(--green);
        border-radius: var(--radius);
        padding: 16px 20px;
        margin-bottom: 20px;
    }
    .url-box-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .url-box-title { font-weight: 600; font-size: 0.85rem; color: var(--green); display: flex; align-items: center; gap: 6px; }
    .url-box-content {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        color: var(--txt2);
        word-break: break-all;
        line-height: 1.5;
        background: var(--bg);
        border-radius: 6px;
        padding: 8px 12px;
        margin-bottom: 8px;
    }
    .url-box-note { font-size: 0.74rem; color: var(--yellow); }
    .btn-copy {
        background: var(--bg3);
        border: 1px solid var(--border);
        color: var(--txt2);
        padding: 4px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.76rem;
        font-family: inherit;
        transition: all .2s;
        white-space: nowrap;
    }
    .btn-copy.copied { border-color: var(--green); color: var(--green); }

    /* HASH DISPLAY */
    .file-hash {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.65rem;
        color: var(--txt2);
        margin-top: 2px;
        opacity: .7;
    }

    /* ADMIN DELETED ROW */
    tr.admin-deleted td { opacity: .5; }
    .deleted-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: var(--red-dim);
        border: 1px solid var(--red);
        border-radius: 4px;
        padding: 2px 8px;
        font-size: 0.7rem;
        color: var(--red);
        margin-top: 4px;
    }
    .deleted-note {
        font-size: 0.72rem;
        color: var(--red);
        margin-top: 3px;
    }

    @media (max-width: 700px) {
        .stats-row { grid-template-columns: 1fr; }
        .upload-row { grid-template-columns: 1fr; }
        .search-input { width: 130px; }
        .duration-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

{{-- SIGNED URL RESULT --}}
@if(session('signed_url'))
<div class="url-box" id="url-result-box">
    <div class="url-box-header">
        <div class="url-box-title">Download Link — {{ session('file_name') }}</div>
        <button class="btn-copy" id="btn-copy-url" onclick="copyUrl()">Copy Link</button>
    </div>
    <div class="url-box-content" id="signed-url-text">{{ session('signed_url') }}</div>
    <div class="url-box-note">This link will expire according to your selected duration. Keep it private.</div>
</div>
@endif

<div class="page-header">
    <div>
        <div class="page-title">🗄️ Your Vault</div>
        <div class="page-subtitle">Files are stored securely in private storage. Access is granted via time-bound signed URLs.</div>
    </div>
</div>

{{-- STATS --}}
@php
    $totalSize  = $files->sum('size');
    $storageLimit = auth()->user()->storage_limit;
    $pct = $storageLimit > 0 ? round(($totalSize / $storageLimit) * 100, 1) : 0;
    $barClass = $pct >= 90 ? 'danger' : ($pct >= 70 ? 'warning' : '');

    $docTypes = ['pdf','doc','docx','txt','xlsx','xls'];
    $imgTypes = ['jpg','jpeg','png','gif','webp','svg'];
    $arcTypes = ['zip','rar','tar','gz','7z'];

    $docSize = 0; $imgSize = 0; $arcSize = 0; $otherSize = 0;
    foreach ($files as $f) {
        $ext = strtolower(pathinfo($f->original_name, PATHINFO_EXTENSION));
        if (in_array($ext, $docTypes)) $docSize += $f->size;
        elseif (in_array($ext, $imgTypes)) $imgSize += $f->size;
        elseif (in_array($ext, $arcTypes)) $arcSize += $f->size;
        else $otherSize += $f->size;
    }

    $fmtSize = function($b) {
        if ($b >= 1073741824) return number_format($b/1073741824, 2) . ' GB';
        if ($b >= 1048576)    return number_format($b/1048576, 1) . ' MB';
        if ($b >= 1024)       return number_format($b/1024, 1) . ' KB';
        return $b . ' B';
    };
@endphp

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-label">Total Files</div>
        <div class="stat-value">{{ $files->count() }}</div>
        <div class="stat-sub">stored files</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Storage Used</div>
        <div class="stat-value">{{ $fmtSize($totalSize) }}</div>
        <div class="stat-sub">of {{ $fmtSize($storageLimit) }} limit</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Security State</div>
        <div class="stat-value" style="color: var(--green);">Active</div>
        <div class="stat-sub">Signed URL · Audit Trail · SHA-256</div>
    </div>
</div>

{{-- STORAGE BAR --}}
<div class="storage-panel">
    <div class="storage-header">
        <span>Storage Capacity</span>
        <strong>{{ $pct }}% used</strong>
    </div>
    <div class="storage-bar-bg">
        <div class="storage-bar-fill {{ $barClass }}" style="width: {{ min($pct, 100) }}%;"></div>
    </div>
    <div class="storage-types">
        @if($docSize > 0)
        <div class="storage-type-badge">
            <div class="storage-type-dot" style="background: var(--blue);"></div>
            Documents {{ $fmtSize($docSize) }}
        </div>
        @endif
        @if($imgSize > 0)
        <div class="storage-type-badge">
            <div class="storage-type-dot" style="background: var(--green);"></div>
            Images {{ $fmtSize($imgSize) }}
        </div>
        @endif
        @if($arcSize > 0)
        <div class="storage-type-badge">
            <div class="storage-type-dot" style="background: var(--yellow);"></div>
            Archives {{ $fmtSize($arcSize) }}
        </div>
        @endif
        @if($otherSize > 0)
        <div class="storage-type-badge">
            <div class="storage-type-dot" style="background: var(--txt2);"></div>
            Others {{ $fmtSize($otherSize) }}
        </div>
        @endif
        @if($files->isEmpty())
        <span style="font-size:0.74rem; color: var(--txt2);">No files uploaded yet.</span>
        @endif
    </div>
</div>

{{-- UPLOAD PANEL --}}
<div class="upload-panel">
    <div class="upload-panel-header">📤 Upload File to Vault</div>
    <div class="upload-panel-body">
        <form action="{{ route('vault.store') }}" method="POST" enctype="multipart/form-data" id="upload-form">
            @csrf
            <div class="drop-zone" id="drop-zone">
                <input type="file" id="file-input" name="file" required accept=".pdf,.png,.jpg,.jpeg,.docx,.xlsx,.zip,.txt">
                <div class="drop-zone-text">Drag and drop file here, or <strong>click to browse</strong></div>
                <div class="allowed-types">Allowed formats: PDF, PNG, JPG, DOCX, XLSX, ZIP, TXT &middot; Max {{ $globalLimit ?? 5 }} MB &middot; 1 file limit</div>
                <div class="drop-zone-file-name" id="chosen-file"></div>
            </div>
            <div class="upload-row">
                <div class="form-group" style="margin-bottom:0">
                    <label for="description">Description (optional)</label>
                    <input type="text" id="description" name="description" placeholder="e.g. Q3 2026 Report" maxlength="255">
                </div>
                <button type="submit" class="btn btn-primary">Upload to Vault</button>
            </div>
        </form>
    </div>
</div>

{{-- FILES LIST --}}
<div class="files-panel">
    <div class="files-panel-header">
        <span>📂 Vault Files <span class="badge badge-blue" style="margin-left:4px;">{{ $files->count() }}</span></span>
        <input type="text" class="search-input" id="file-search" placeholder="Search filename...">
    </div>

    @if($files->isEmpty())
        <div class="empty-state">
            <h3>Vault is empty</h3>
            <p>Upload your first file using the form above.</p>
        </div>
    @else
        <div class="table-wrap">
            <table id="file-table">
                <thead>
                    <tr>
                        <th>File Name</th>
                        <th>Description</th>
                        <th>Size</th>
                        <th>Uploaded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($files as $file)
                    <tr class="{{ $file->is_admin_deleted ? 'admin-deleted' : '' }}" data-name="{{ strtolower($file->original_name) }}">
                        <td>
                            <span class="mono" style="font-size:.85rem;">{{ $file->original_name }}</span>
                            @if($file->sha256_hash)
                            <div class="file-hash" title="SHA-256: {{ $file->sha256_hash }}">
                                SHA-256: {{ substr($file->sha256_hash, 0, 16) }}…
                            </div>
                            @endif
                            @if($file->is_admin_deleted)
                            <div class="deleted-badge">Deleted by Admin</div>
                            <div class="deleted-note">Reason: {{ $file->admin_deletion_note }}</div>
                            @endif
                        </td>
                        <td><span style="color:var(--txt2)">{{ $file->description ?: '—' }}</span></td>
                        <td><span class="badge badge-blue">{{ $file->formatted_size }}</span></td>
                        <td style="color:var(--txt2);font-size:.8rem;">{{ $file->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <div class="file-actions">
                                @if(!$file->is_admin_deleted)
                                <button class="btn btn-secondary btn-sm"
                                    onclick="openLinkModal({{ $file->id }}, '{{ addslashes($file->original_name) }}')"
                                    title="Generate temporary download link">
                                    Link
                                </button>
                                <a href="{{ route('vault.logs', $file) }}" class="btn btn-secondary btn-sm">Logs</a>
                                <form action="{{ route('vault.destroy', $file) }}" method="POST"
                                    onsubmit="return confirm('Permanently delete this file?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                                @else
                                <span style="font-size:.76rem;color:var(--txt2);">Unavailable</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- LINK MODAL --}}
<div class="link-modal-overlay" id="link-modal">
    <div class="link-modal">
        <div class="link-modal-title">Generate Download Link</div>
        <div class="link-modal-sub" id="modal-file-name">—</div>
        <div style="font-size:.82rem; color:var(--txt2); margin-bottom:10px;">Select expiration window:</div>
        <div class="duration-grid">
            <button class="dur-btn" onclick="setDur(5)">5 mins</button>
            <button class="dur-btn active" onclick="setDur(10)">10 mins</button>
            <button class="dur-btn" onclick="setDur(30)">30 mins</button>
            <button class="dur-btn" onclick="setDur(60)">1 hour</button>
            <button class="dur-btn" onclick="setDur(120)">2 hours</button>
            <button class="dur-btn" onclick="setDur(360)">6 hours</button>
            <button class="dur-btn" onclick="setDur(720)">12 hours</button>
            <button class="dur-btn" onclick="setDur(1440)">24 hours</button>
        </div>
        <form id="link-form" method="GET">
            <input type="hidden" name="duration" id="duration-val" value="10">
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeLinkModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Generate Link</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// DRAG & DROP
const dropZone   = document.getElementById('drop-zone');
const fileInput  = document.getElementById('file-input');
const chosenFile = document.getElementById('chosen-file');

fileInput.addEventListener('change', () => {
    if (fileInput.files.length > 0) {
        chosenFile.textContent = 'Selected: ' + fileInput.files[0].name;
    }
});
['dragenter','dragover'].forEach(e => dropZone.addEventListener(e, ev => {
    ev.preventDefault(); dropZone.classList.add('drag-over');
}));
['dragleave','drop'].forEach(e => dropZone.addEventListener(e, ev => {
    ev.preventDefault(); dropZone.classList.remove('drag-over');
}));
dropZone.addEventListener('drop', ev => {
    const files = ev.dataTransfer.files;
    if (files.length) {
        fileInput.files = files;
        chosenFile.textContent = 'Selected: ' + files[0].name;
    }
});

// SEARCH
document.getElementById('file-search').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#file-table tbody tr').forEach(row => {
        row.style.display = row.dataset.name.includes(q) ? '' : 'none';
    });
});

// LINK MODAL
let currentFileId = null;
let currentDur = 10;
function openLinkModal(id, name) {
    currentFileId = id;
    document.getElementById('modal-file-name').textContent = name;
    document.getElementById('link-modal').classList.add('active');
}
function closeLinkModal() {
    document.getElementById('link-modal').classList.remove('active');
}
function setDur(min) {
    currentDur = min;
    document.getElementById('duration-val').value = min;
    document.querySelectorAll('.dur-btn').forEach(b => b.classList.remove('active'));
    event.target.classList.add('active');
}
document.getElementById('link-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const dur = document.getElementById('duration-val').value;
    window.location.href = '/vault/' + currentFileId + '/link?duration=' + dur;
});
document.getElementById('link-modal').addEventListener('click', function(e) {
    if (e.target === this) closeLinkModal();
});

// COPY URL
function copyUrl() {
    const text = document.getElementById('signed-url-text').textContent.trim();
    navigator.clipboard.writeText(text).then(() => {
        const btn = document.getElementById('btn-copy-url');
        btn.textContent = 'Copied';
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = 'Copy Link'; btn.classList.remove('copied'); }, 2000);
    });
}
</script>
@endpush

@endsection
