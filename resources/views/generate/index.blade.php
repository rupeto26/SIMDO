@extends('layouts.app')

@section('title', 'Generate Dokumen')
@section('page-title', 'Generate Dokumen')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-auto flex-grow-1">
                    <input type="text" name="search" class="form-control" placeholder="Cari template..." value="{{ $search }}">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i> Cari</button>
                </div>
            </form>

            <div class="row g-3">
                @forelse ($templates as $template)
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <span class="badge text-bg-secondary mb-2">{{ $template->kategori }}</span>
                                <h5 class="card-title">{{ $template->nama }}</h5>
                                <p class="card-text text-muted small">{{ $template->deskripsi }}</p>
                                <a href="{{ route('generate.create', $template) }}" class="btn btn-primary">
                                    <i class="bi bi-magic"></i> Generate
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center text-muted py-5">Belum ada template yang Published.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
