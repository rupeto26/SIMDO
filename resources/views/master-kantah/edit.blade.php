@extends('layouts.app')

@section('title', 'Edit Kantah')
@section('page-title', 'Edit Kantah')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('master-kantah.update', $kantah) }}">
                @csrf
                @method('PUT')
                @include('master-kantah._form')

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('master-kantah.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
