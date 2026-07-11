@extends('layouts.app')

@section('title', 'Master Kantah')
@section('page-title', 'Master Kantah')

@section('page-actions')
    @if (!$trashed)
        <a href="{{ route('master-kantah.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kantah
        </a>
    @endif
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-auto flex-grow-1">
                    <input type="text" name="search" class="form-control" placeholder="Cari kode atau nama..." value="{{ $search }}">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i> Cari</button>
                </div>
                <div class="col-auto">
                    <a href="{{ route('master-kantah.index', ['trashed' => $trashed ? null : 1]) }}" class="btn btn-outline-secondary">
                        {{ $trashed ? 'Lihat Aktif' : 'Lihat Terhapus' }}
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kanwil</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kantah as $item)
                            <tr>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kanwil?->nama ?? '-' }}</td>
                                <td class="text-end">
                                    @if ($trashed)
                                        <form method="POST" action="{{ route('master-kantah.restore', $item->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('master-kantah.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('master-kantah.destroy', $item) }}" class="d-inline" data-confirm="Hapus kantah ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <x-per-page-selector :per-page="$perPage" />
                {{ $kantah->links() }}
            </div>
        </div>
    </div>
@endsection
