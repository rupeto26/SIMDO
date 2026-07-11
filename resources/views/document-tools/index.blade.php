@extends('layouts.app')

@section('title', 'Konversi Dokumen')
@section('page-title', 'Konversi Dokumen')

@section('content')
    <p class="text-muted">Gabungkan, pisahkan, putar, kompres, atau konversi format dokumen PDF/Word.</p>

    <div class="row g-3">
        @foreach ($tools as $tool)
            <div class="col-md-4 col-sm-6">
                <a href="{{ route('document-tools.show', $tool->value) }}" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="fs-1 text-primary mb-2"><i class="bi {{ $tool->icon() }}"></i></div>
                            <h5 class="card-title text-body">
                                {{ $tool->label() }}
                                @if ($tool->isBestEffort())
                                    <span class="badge text-bg-warning ms-1">Terbatas</span>
                                @endif
                            </h5>
                            <p class="card-text text-muted small">{{ $tool->description() }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection
