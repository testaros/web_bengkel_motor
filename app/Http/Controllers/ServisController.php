<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Servis;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServisController extends Controller
{
    private function rules(): array
    {
        return [
            'motor_id'       => 'required|exists:motor,id',
            'tanggal_servis' => 'required|date',
            'keluhan'        => 'required|string',
            'tindakan'       => 'nullable|string',
            'status'         => 'required|in:menunggu,dikerjakan,selesai',
            'biaya'          => 'required|integer|min:0',
        ];
    }

    public function index()
    {
        $servis = Servis::with('motor.pelanggan')->latest('id')->get();
        return view('servis.index', compact('servis'));
    }

    public function create()
    {
        $daftarMotor = Motor::with('pelanggan')->orderBy('no_polisi')->get();
        return view('servis.create', compact('daftarMotor'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['user_id'] = Auth::id();   

        Servis::create($data);

        return redirect()->route('servis.index')->with('success', 'Data servis berhasil ditambahkan.');
    }

    public function edit(Servis $servis)
    {
        $daftarMotor = Motor::with('pelanggan')->orderBy('no_polisi')->get();
        return view('servis.edit', compact('servis', 'daftarMotor'));
    }

    public function update(Request $request, Servis $servis)
    {
        $servis->update($request->validate($this->rules()));

        return redirect()->route('servis.index')->with('success', 'Data servis berhasil diperbarui.');
    }

    public function destroy(Servis $servis)
    {
        try {
            $servis->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Servis tidak bisa dihapus karena sudah memiliki data pembayaran.');
        }

        return redirect()->route('servis.index')->with('success', 'Data servis berhasil dihapus.');
    }
}
?>