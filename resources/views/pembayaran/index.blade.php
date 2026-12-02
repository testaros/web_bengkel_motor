@extends('layouts.app')
@section('title', 'Data Pembayaran')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Pembayaran</h4>
        <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">+ Tambah Pembayaran</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th><th>Servis</th><th>Tanggal Bayar</th><th>Jumlah Bayar</th><th>Metode</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayaran as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#{{ $p->servis->id }} - {{ $p->servis->motor->no_polisi }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d-m-Y') }}</td>
                            <td>Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                            <td>{{ strtoupper($p->metode_pembayaran) }}</td>
                            <td>
                                <span class="badge text-bg-{{ $p->status === 'lunas' ? 'success' : 'warning' }}">
                                    {{ $p->status === 'lunas' ? 'Lunas' : 'Belum lunas' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pembayaran.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('pembayaran.destroy', $p) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus pembayaran ini?')">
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