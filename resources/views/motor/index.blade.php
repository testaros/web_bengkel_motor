@extends('layouts.app')
@section('title', 'Data Motor')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Motor</h4>
        <a href="{{ route('motor.create') }}" class="btn btn-primary">+ Tambah Motor</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th><th>No. Polisi</th><th>Merek</th><th>Tipe</th><th>Tahun</th><th>Pemilik</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($motor as $m)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $m->no_polisi }}</td>
                            <td>{{ $m->merek }}</td>
                            <td>{{ $m->tipe }}</td>
                            <td>{{ $m->tahun }}</td>
                            <td>{{ $m->pelanggan->nama }}</td>
                            <td>
                                <a href="{{ route('motor.edit', $m) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('motor.destroy', $m) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus motor ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection