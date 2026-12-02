@extends('layouts.app')
@section('title', 'Edit Servis')

@section('content')
    <h4 class="mb-3">Edit Servis</h4>
    <div class="card"><div class="card-body">
        <form action="{{ route('servis.update', $servis) }}" method="POST">
            @csrf
            @method('PUT')
            @include('servis._form')
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('servis.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection