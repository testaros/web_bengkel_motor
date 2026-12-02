@extends('layouts.app')
@section('title', 'Tambah Motor')

@section('content')
    <h4 class="mb-3">Tambah Motor</h4>
    <div class="card"><div class="card-body">
        <form action="{{ route('motor.store') }}" method="POST">
            @csrf
            @include('motor._form')
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('motor.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection