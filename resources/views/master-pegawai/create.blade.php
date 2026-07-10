@extends('layouts.app')

@section('title', 'Tambah Pegawai')
@section('page-title', 'Tambah Pegawai')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('master-pegawai.store') }}">
                @csrf
                @include('master-pegawai._form', ['pegawai' => null])

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('master-pegawai.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
