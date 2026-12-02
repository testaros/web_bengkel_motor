<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::latest('id')->get();
        return view('pelanggan.index', compact('pelanggan'));
    }

    // Form tambah
    public function create()
    {
        return view('pelanggan.create');
    }

    // simpan data baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:100',
            'no_hp'  => 'required|string|max:20|unique:pelanggan,no_hp',
            'alamat' => 'nullable|string',
        ]);

        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    // Form edit 
    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    // simpan perubahan
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:100',
            'no_hp'  => ['required', 'string', 'max:20', Rule::unique('pelanggan', 'no_hp')->ignore($pelanggan->id)],
            'alamat' => 'nullable|string',
        ]);

        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Pelanggan $pelanggan)
    {
        try {
            $pelanggan->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Pelanggan tidak bisa dihapus karena masih memiliki data motor.');
        }

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
?>