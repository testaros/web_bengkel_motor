<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    private function rules(?int $ignoreId = null): array
    {
        return [
            // 1 servis hanya boleh punya 1 pembayaran
            'servis_id'         => ['required', 'exists:servis,id', Rule::unique('pembayaran', 'servis_id')->ignore($ignoreId)],
            'tanggal_bayar'     => 'required|date',
            'jumlah_bayar'      => 'required|integer|min:0',
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
        ];
    }

    // Status ditentukan otomatis: lunas jika jumlah bayar >= biaya servis
    private function hitungStatus(array $data): string
    {
        $biaya = Servis::findOrFail($data['servis_id'])->biaya;

        return $data['jumlah_bayar'] >= $biaya ? 'lunas' : 'belum_lunas';
    }

    public function index()
    {
        $pembayaran = Pembayaran::with('servis.motor')->latest('id')->get();
        return view('pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        // Hanya servis yang belum punya pembayaran
        $daftarServis = Servis::with('motor')->doesntHave('pembayaran')->latest('id')->get();
        return view('pembayaran.create', compact('daftarServis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['status'] = $this->hitungStatus($data);

        Pembayaran::create($data);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        // Servis yang belum dibayar + servis milik pembayaran ini sendiri
        $daftarServis = Servis::with('motor')
            ->where(function ($q) use ($pembayaran) {
                $q->doesntHave('pembayaran')->orWhere('id', $pembayaran->servis_id);
            })
            ->latest('id')->get();

        return view('pembayaran.edit', compact('pembayaran', 'daftarServis'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate($this->rules($pembayaran->id));
        $data['status'] = $this->hitungStatus($data);

        $pembayaran->update($data);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dihapus.');
    }
}