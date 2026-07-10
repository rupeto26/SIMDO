@extends('layouts.app')

@section('title', 'Edit Pegawai')
@section('page-title', 'Edit Pegawai')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('master-pegawai.update', $pegawai) }}">
                @csrf
                @method('PUT')
                @include('master-pegawai._form')

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('master-pegawai.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
