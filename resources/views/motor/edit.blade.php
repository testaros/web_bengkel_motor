@extends('layouts.app')
@section('title', 'Edit Motor')

@section('content')
    <h4 class="mb-3">Edit Motor</h4>
    <div class="card"><div class="card-body">
        <form action="{{ route('motor.update', $motor) }}" method="POST">
            @csrf
            @method('PUT')
            @include('motor._form')
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('motor.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection