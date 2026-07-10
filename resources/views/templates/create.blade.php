@extends('layouts.app')

@php
    $indexRoute = $v2 ? 'templates-v2.index' : 'templates.index';
    $storeRoute = $v2 ? 'templates-v2.store' : 'templates.store';
    $pageTitle = $v2 ? 'Upload Template v2' : 'Upload Template';
@endphp

@section('title', $pageTitle)
@section('page-title', $pageTitle)

@section('content')
    <div class="card">
        <div class="card-body">
            @if ($v2)
                <div class="alert alert-info">
                    Template ini akan ditandai sebagai <strong>format baku dan terkunci</strong> (Template v2) —
                    setelah diunggah, tentukan detail (placeholder) mana saja yang boleh diubah operator di halaman
                    detail template.
                </div>
            @endif

            <form method="POST" action="{{ route($storeRoute) }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Template <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori Dokumen <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori" value="{{ old('kategori') }}" placeholder="mis. Surat Tugas, Nota Dinas" required>
                    @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">File Template (.docx) <span class="text-danger">*</span></label>
                    <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".docx" required>
                    <div class="form-text">Maksimum {{ config('simdo.template_max_size_mb') }} MB. File .docm/bermacro akan ditolak.</div>
                    @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary">Upload</button>
                <a href="{{ route($indexRoute) }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
