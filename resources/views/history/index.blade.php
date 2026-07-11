@extends('layouts.app')

@section('title', 'Riwayat Dokumen')
@section('page-title', 'Riwayat Dokumen')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-auto flex-grow-1">
                    <input type="text" name="search" class="form-control" placeholder="Cari nomor dokumen atau nama template..." value="{{ $search }}">
                </div>
                <div class="col-auto">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach (['completed' => 'Completed', 'processing' => 'Processing', 'failed' => 'Failed'] as $value => $label)
                            <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i> Cari</button>
                </div>
                @if (auth()->user()->isAdministrator())
                    <div class="col-auto">
                        <a href="{{ route('history.index', ['trashed' => $trashed ? null : 1]) }}" class="btn btn-outline-secondary">
                            {{ $trashed ? 'Lihat Aktif' : 'Lihat Terhapus' }}
                        </a>
                    </div>
                @endif
            </form>

            @php $isAdmin = auth()->user()->isAdministrator(); @endphp

            {{-- Empty-bodied form: the bulk-delete button and every row
                 checkbox reference it via form="bulk-history-form" instead
                 of nesting inside it, so each row's own Pulihkan/Hapus/Hapus
                 Permanen forms stay independent (their own confirm(), own
                 target URL) without two forms overlapping in one <tr>. --}}
            <form
                method="POST"
                action="{{ route($trashed ? 'history.bulk-force-destroy' : 'history.bulk-destroy') }}"
                id="bulk-history-form"
                data-confirm="{{ $trashed ? 'Hapus permanen seluruh dokumen terpilih? Tindakan ini tidak dapat dibatalkan.' : 'Hapus seluruh riwayat dokumen terpilih? Dapat dipulihkan kembali dari menu Lihat Terhapus.' }}"
                data-confirm-label="{{ $trashed ? 'Ya, Hapus Permanen' : 'Ya, Hapus' }}"
            >
                @csrf
            </form>

            @if ($isAdmin)
                <div class="mb-2">
                    <button type="submit" form="bulk-history-form" class="btn btn-sm btn-outline-danger" id="bulk-delete-btn" disabled>
                        <i class="bi bi-trash"></i> {{ $trashed ? 'Hapus Permanen Terpilih' : 'Hapus Terpilih' }}
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            @if ($isAdmin)
                                <th style="width: 2rem;">
                                    <input type="checkbox" class="form-check-input" id="select-all-checkbox">
                                </th>
                            @endif
                            <th>Nomor Dokumen</th>
                            <th>Template</th>
                            <th>Dibuat Oleh</th>
                            <th>Waktu Generate</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $document)
                            <tr>
                                @if ($isAdmin)
                                    <td>
                                        <input type="checkbox" class="form-check-input row-checkbox" name="ids[]" value="{{ $document->id }}" form="bulk-history-form">
                                    </td>
                                @endif
                                <td>{{ $document->nomor_dokumen }}</td>
                                <td>
                                    {{ $document->templateVersion?->template?->nama ?? '(template dihapus)' }}
                                    @if ($document->templateVersion)
                                        (v{{ $document->templateVersion->versi }})
                                    @endif
                                </td>
                                <td>{{ $document->generator?->name }}</td>
                                <td>{{ $document->generated_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge {{ match($document->status->value) {
                                        'completed' => 'text-bg-success',
                                        'failed' => 'text-bg-danger',
                                        default => 'text-bg-warning',
                                    } }}">
                                        {{ $document->status->label() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if ($trashed)
                                        @if ($isAdmin)
                                            <form method="POST" action="{{ route('history.restore', $document->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('history.force-destroy', $document->id) }}" class="d-inline" data-confirm="Hapus permanen riwayat dokumen ini? Tindakan ini tidak dapat dibatalkan." data-confirm-label="Ya, Hapus Permanen">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash-fill"></i> Hapus Permanen
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        @if ($document->status->value === 'completed')
                                            <a href="{{ route('history.download-docx', $document) }}" class="btn btn-sm btn-outline-primary" download>
                                                <i class="bi bi-file-earmark-word"></i> DOCX
                                            </a>
                                            <a href="{{ route('history.download-pdf', $document) }}" class="btn btn-sm btn-outline-danger" download>
                                                <i class="bi bi-file-earmark-pdf"></i> PDF
                                            </a>
                                        @endif
                                        @if ($isAdmin)
                                            <form method="POST" action="{{ route('history.destroy', $document) }}" class="d-inline" data-confirm="Hapus riwayat dokumen ini? Dapat dipulihkan kembali dari menu Lihat Terhapus.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center text-muted py-4">Belum ada riwayat dokumen.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <x-per-page-selector :per-page="$perPage" />
                {{ $documents->links() }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var bulkForm = document.getElementById('bulk-history-form');
    if (!bulkForm) return;

    var selectAll = document.getElementById('select-all-checkbox');
    var bulkDeleteBtn = document.getElementById('bulk-delete-btn');

    function rowCheckboxes() {
        // Not DOM descendants of bulkForm -- they're linked to it via the
        // form="bulk-history-form" attribute so each row's own Pulihkan/
        // Hapus form can stay independent -- so query the whole document.
        return document.querySelectorAll('.row-checkbox');
    }

    function refreshBulkButton() {
        if (!bulkDeleteBtn) return;
        var anyChecked = Array.prototype.some.call(rowCheckboxes(), function (cb) { return cb.checked; });
        bulkDeleteBtn.disabled = !anyChecked;
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            rowCheckboxes().forEach(function (cb) { cb.checked = selectAll.checked; });
            refreshBulkButton();
        });
    }

    document.addEventListener('change', function (event) {
        if (!event.target.classList.contains('row-checkbox')) return;
        if (selectAll && !event.target.checked) selectAll.checked = false;
        refreshBulkButton();
    });
})();
</script>
@endpush
