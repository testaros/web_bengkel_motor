@extends('layouts.app')
@section('title', 'Data Servis')

@section('content')
    @php
        $badge = ['menunggu' => 'warning', 'dikerjakan' => 'primary', 'selesai' => 'success'];
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Servis</h4>
        <a href="{{ route('servis.create') }}" class="btn btn-primary">+ Tambah Servis</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th><th>Tanggal</th><th>Motor</th><th>Keluhan</th><th>Status</th><th>Biaya</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servis as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($s->tanggal_servis)->format('d-m-Y') }}</td>
                            <td>
                                {{ $s->motor->no_polisi }} - {{ $s->motor->merek }} {{ $s->motor->tipe }}
                                <div class="small text-body-secondary">{{ $s->motor->pelanggan->nama }}</div>
                            </td>
                            <td>{{ $s->keluhan }}</td>
                            <td><span class="badge text-bg-{{ $badge[$s->status] }}">{{ ucfirst($s->status) }}</span></td>
                            <td>Rp {{ number_format($s->biaya, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('servis.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('servis.destroy', $s) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus data servis ini?')">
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