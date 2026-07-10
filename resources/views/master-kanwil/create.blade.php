@extends('layouts.app')

@section('title', 'Tambah Kanwil')
@section('page-title', 'Tambah Kanwil')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('master-kanwil.store') }}">
                @csrf
                @include('master-kanwil._form', ['kanwil' => null])

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('master-kanwil.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
