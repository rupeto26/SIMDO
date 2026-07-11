@extends('layouts.app')

@php
    $routePrefix = $v2 ? 'templates-v2' : 'templates';
@endphp

@section('title', $template->nama)
@section('page-title', $template->nama)

@section('page-actions')
    <a href="{{ route("{$routePrefix}.index") }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <form method="POST" action="{{ route("{$routePrefix}.destroy", $template) }}" class="d-inline" data-confirm="Hapus template ini? Template dapat dipulihkan kembali dari menu Lihat Terhapus.">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash"></i> Hapus
        </button>
    </form>
@endsection

@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                @if ($template->is_locked_format)
                    <dt class="col-sm-2">Tipe</dt>
                    <dd class="col-sm-10"><span class="badge text-bg-dark"><i class="bi bi-file-earmark-lock"></i> Template v2 (format terkunci)</span></dd>
                @endif
                <dt class="col-sm-2">Kategori</dt>
                <dd class="col-sm-10">{{ $template->kategori }}</dd>
                <dt class="col-sm-2">Status</dt>
                <dd class="col-sm-10">
                    <span class="badge {{ match($template->status->value) {
                        'published' => 'text-bg-success',
                        'archived' => 'text-bg-secondary',
                        default => 'text-bg-warning',
                    } }}">
                        {{ $template->status->label() }}
                    </span>
                </dd>
                @if ($template->deskripsi)
                    <dt class="col-sm-2">Deskripsi</dt>
                    <dd class="col-sm-10">{{ $template->deskripsi }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Unggah Versi Baru</div>
        <div class="card-body">
            <form method="POST" action="{{ route("{$routePrefix}.versions.store", $template) }}" enctype="multipart/form-data" class="row g-2">
                @csrf
                <div class="col-md-9">
                    <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".docx" required>
                    @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Unggah Versi Baru</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Daftar Versi</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Versi</th>
                            <th>Status</th>
                            <th>File</th>
                            <th>Diunggah Oleh</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($template->versions->sortByDesc('versi') as $version)
                            <tr>
                                <td>v{{ $version->versi }}</td>
                                <td>
                                    <span class="badge {{ match($version->status_publish->value) {
                                        'published' => 'text-bg-success',
                                        'archived' => 'text-bg-secondary',
                                        default => 'text-bg-warning',
                                    } }}">
                                        {{ $version->status_publish->label() }}
                                    </span>
                                </td>
                                <td>{{ $version->original_filename }}</td>
                                <td>{{ $version->uploader?->name }}</td>
                                <td class="text-end">
                                    @if ($version->status_publish->value === 'draft')
                                        <form method="POST" action="{{ route("{$routePrefix}.versions.publish", [$template, $version]) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" {{ $version->is($latestVersion) && $publishErrors !== [] ? 'disabled' : '' }}>
                                                <i class="bi bi-send-check"></i> Publish
                                            </button>
                                        </form>
                                    @elseif ($version->status_publish->value === 'published')
                                        <form method="POST" action="{{ route("{$routePrefix}.versions.archive", [$template, $version]) }}" class="d-inline" data-confirm="Arsipkan versi ini?" data-confirm-title="Konfirmasi Arsip" data-confirm-label="Ya, Arsipkan">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-archive"></i> Archive
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($latestVersion && $latestVersion->status_publish->value === 'draft' && $publishErrors !== [])
                <div class="alert alert-warning mb-0">
                    <strong>Belum siap dipublikasikan:</strong>
                    <ul class="mb-0">
                        @foreach ($publishErrors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    @if ($latestVersion)
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Placeholder Mapping (v{{ $latestVersion->versi }})</span>
                @if ($latestVersion->status_publish->value === 'draft')
                    <div>
                        <form method="POST" action="{{ route("{$routePrefix}.placeholders.detect", [$template, $latestVersion]) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-magic"></i> Deteksi Otomatis
                            </button>
                        </form>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal-add-placeholder">
                            <i class="bi bi-plus-lg"></i> Tambah Placeholder
                        </button>
                    </div>
                @endif
            </div>
            <div class="card-body">
                @if ($latestVersion->status_publish->value !== 'draft')
                    <div class="alert alert-info mb-3">
                        Versi ini sudah {{ $latestVersion->status_publish->label() }} dan tidak dapat diubah. Unggah versi baru untuk mengubah placeholder.
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Label</th>
                                <th>Tipe</th>
                                <th>Datasource</th>
                                <th>Wajib</th>
                                <th>Repeatable</th>
                                <th>Grup</th>
                                <th>Formula</th>
                                @if ($latestVersion->status_publish->value === 'draft')
                                    <th class="text-end">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestVersion->placeholders as $placeholder)
                                <tr>
                                    <td><code>{{ '{'.'{'.$placeholder->nama.'}'.'}' }}</code></td>
                                    <td>{{ $placeholder->label }}</td>
                                    <td>{{ $placeholder->tipe->label() }}</td>
                                    <td>{{ $placeholder->datasource ?? '-' }}</td>
                                    <td>{{ $placeholder->required ? 'Ya' : 'Tidak' }}</td>
                                    <td>{{ $placeholder->repeatable ? 'Ya' : 'Tidak' }}</td>
                                    <td>{{ $placeholder->repeat_group ?? '-' }}</td>
                                    <td>{{ $placeholder->formula?->formula ?? '-' }}</td>
                                    @if ($latestVersion->status_publish->value === 'draft')
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit-placeholder-{{ $placeholder->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" action="{{ route("{$routePrefix}.placeholders.destroy", [$template, $latestVersion, $placeholder]) }}" class="d-inline" data-confirm="Hapus placeholder ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">Belum ada placeholder.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if ($latestVersion->status_publish->value === 'draft')
            @include('templates._placeholder-modal', ['template' => $template, 'version' => $latestVersion, 'routePrefix' => $routePrefix])

            @foreach ($latestVersion->placeholders as $placeholder)
                @include('templates._placeholder-edit-modal', ['template' => $template, 'version' => $latestVersion, 'placeholder' => $placeholder, 'routePrefix' => $routePrefix])
            @endforeach
        @endif
    @endif
@endsection
