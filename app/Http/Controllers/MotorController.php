<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Pelanggan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MotorController extends Controller
{
    private function rules(?int $ignoreId = null): array
    {
        return [
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'no_polisi'    => ['required', 'string', 'max:15', Rule::unique('motor', 'no_polisi')->ignore($ignoreId)],
            'merek'        => 'required|string|max:50',
            'tipe'         => 'required|string|max:50',
            'tahun'        => 'required|integer|min:1980|max:' . (date('Y') + 1),
        ];
    }

    public function index()
    {
        // ambil data pemilik sekaligus 
        $motor = Motor::with('pelanggan')->latest('id')->get();
        return view('motor.index', compact('motor'));
    }

    public function create()
    {
        $daftarPelanggan = Pelanggan::orderBy('nama')->get();
        return view('motor.create', compact('daftarPelanggan'));
    }

    public function store(Request $request)
    {
        Motor::create($request->validate($this->rules()));

        return redirect()->route('motor.index')->with('success', 'Motor berhasil ditambahkan.');
    }

    public function edit(Motor $motor)
    {
        $daftarPelanggan = Pelanggan::orderBy('nama')->get();
        return view('motor.edit', compact('motor', 'daftarPelanggan'));
    }

    public function update(Request $request, Motor $motor)
    {
        $motor->update($request->validate($this->rules($motor->id)));

        return redirect()->route('motor.index')->with('success', 'Motor berhasil diperbarui.');
    }

    public function destroy(Motor $motor)
    {
        try {
            $motor->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Motor tidak bisa dihapus karena masih memiliki riwayat servis.');
        }

        return redirect()->route('motor.index')->with('success', 'Motor berhasil dihapus.');
    }
}