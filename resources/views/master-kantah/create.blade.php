@extends('layouts.app')

@section('title', 'Tambah Kantah')
@section('page-title', 'Tambah Kantah')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('master-kantah.store') }}">
                @csrf
                @include('master-kantah._form', ['kantah' => null])

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('master-kantah.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
