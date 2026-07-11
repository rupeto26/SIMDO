@extends('layouts.app')

@php
    $routePrefix = $v2 ? 'templates-v2' : 'templates';
    $indexRoute = "{$routePrefix}.index";
    $createRoute = "{$routePrefix}.create";
    $pageTitle = $v2 ? 'Template v2' : 'Template Studio';
@endphp

@section('title', $pageTitle)
@section('page-title', $pageTitle)

@section('page-actions')
    @if (!$trashed)
        <a href="{{ route($createRoute) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Upload Template
        </a>
    @endif
@endsection

@section('content')
    @if ($v2)
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            Template v2 untuk jenis dokumen dengan <strong>format baku dan terkunci</strong> — hanya bagian tertentu
            (detail jenis dokumen) yang bisa diubah operator, sisanya tetap mengikuti format asli yang diatur Admin.
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-auto flex-grow-1">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau kategori..." value="{{ $search }}">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i> Cari</button>
                </div>
                <div class="col-auto">
                    <a href="{{ route($indexRoute, ['trashed' => $trashed ? null : 1]) }}" class="btn btn-outline-secondary">
                        {{ $trashed ? 'Lihat Aktif' : 'Lihat Terhapus' }}
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Versi Terbaru</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($templates as $item)
                            @php $latest = $item->versions->sortByDesc('versi')->first(); @endphp
                            <tr>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>
                                    <span class="badge {{ match($item->status->value) {
                                        'published' => 'text-bg-success',
                                        'archived' => 'text-bg-secondary',
                                        default => 'text-bg-warning',
                                    } }}">
                                        {{ $item->status->label() }}
                                    </span>
                                </td>
                                <td>{{ $latest ? 'v'.$latest->versi : '-' }}</td>
                                <td class="text-end">
                                    @if ($trashed)
                                        <form method="POST" action="{{ route("{$routePrefix}.restore", $item->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route("{$routePrefix}.show", $item) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <form method="POST" action="{{ route("{$routePrefix}.destroy", $item) }}" class="d-inline" data-confirm="Hapus template ini? Template dapat dipulihkan kembali dari menu Lihat Terhapus.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <x-per-page-selector :per-page="$perPage" />
                {{ $templates->links() }}
            </div>
        </div>
    </div>
@endsection
