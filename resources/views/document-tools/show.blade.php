@extends('layouts.app')

@section('title', $tool->label())
@section('page-title', $tool->label())

@section('content')
    <div class="mb-3">
        <a href="{{ route('document-tools.index') }}" class="text-decoration-none small">
            <i class="bi bi-arrow-left"></i> Kembali ke Konversi Dokumen
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="fs-2 text-primary"><i class="bi {{ $tool->icon() }}"></i></div>
                        <h5 class="mb-0">{{ $tool->label() }}</h5>
                    </div>
                    <p class="text-muted">{{ $tool->description() }}</p>

                    @if ($tool->isBestEffort())
                        <div class="alert alert-warning small">
                            <i class="bi bi-exclamation-triangle"></i>
                            Hasil bersifat terbatas (best-effort): format/tata letak asli tidak selalu bisa dipertahankan sepenuhnya.
                        </div>
                    @endif

                    @error('file')<div class="alert alert-danger small">{{ $message }}</div>@enderror
                    @error('files')<div class="alert alert-danger small">{{ $message }}</div>@enderror

                    <form method="POST" action="{{ route('document-tools.process', $tool->value) }}" enctype="multipart/form-data">
                        @csrf

                        @if ($tool->allowsMultipleFiles())
                            <div class="mb-3">
                                <label for="files" class="form-label">Pilih file ({{ strtoupper(implode(', ', $tool->acceptedExtensions())) }}, minimal 2)</label>
                                <input
                                    type="file"
                                    class="form-control @error('files.*') is-invalid @enderror"
                                    id="files"
                                    name="files[]"
                                    accept="{{ collect($tool->acceptedExtensions())->map(fn ($ext) => '.'.$ext)->implode(',') }}"
                                    multiple
                                    required
                                >
                                @error('files.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        @else
                            <div class="mb-3">
                                <label for="file" class="form-label">Pilih file ({{ strtoupper(implode(', ', $tool->acceptedExtensions())) }})</label>
                                <input
                                    type="file"
                                    class="form-control @error('file') is-invalid @enderror"
                                    id="file"
                                    name="file"
                                    accept="{{ collect($tool->acceptedExtensions())->map(fn ($ext) => '.'.$ext)->implode(',') }}"
                                    required
                                >
                            </div>
                        @endif

                        @if ($tool->value === 'rotate')
                            <div class="mb-3">
                                <label for="degrees" class="form-label">Putar sebanyak</label>
                                <select class="form-select @error('degrees') is-invalid @enderror" id="degrees" name="degrees" required>
                                    <option value="90">90&deg; (searah jarum jam)</option>
                                    <option value="180">180&deg;</option>
                                    <option value="270">270&deg; (berlawanan jarum jam)</option>
                                </select>
                                @error('degrees')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        @endif

                        @if ($tool->value === 'compress')
                            <div class="mb-3">
                                <label for="level" class="form-label">Tingkat kompresi</label>
                                <select class="form-select @error('level') is-invalid @enderror" id="level" name="level" required>
                                    <option value="maksimal" selected>Maksimal (ukuran terkecil, gambar ~72dpi)</option>
                                    <option value="seimbang">Seimbang (ukuran sedang, gambar ~150dpi)</option>
                                    <option value="kualitas">Kualitas tinggi (ukuran lebih besar, gambar ~300dpi)</option>
                                </select>
                                <div class="form-text">
                                    Reduksi ukuran bergantung pada isi PDF: dokumen berisi banyak gambar/scan bisa mengecil drastis, dokumen berupa teks/vektor saja hanya akan sedikit mengecil karena memang tidak banyak yang bisa dikompres.
                                </div>
                                @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary">
                            <i class="bi {{ $tool->icon() }}"></i> Proses &amp; Unduh
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
