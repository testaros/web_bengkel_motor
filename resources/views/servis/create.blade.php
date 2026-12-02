@extends('layouts.app')
@section('title', 'Tambah Servis')

@section('content')
    <h4 class="mb-3">Tambah Servis</h4>
    <div class="card"><div class="card-body">
        <form action="{{ route('servis.store') }}" method="POST">
            @csrf
            @include('servis._form')
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('servis.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection