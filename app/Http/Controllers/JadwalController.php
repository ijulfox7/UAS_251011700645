<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Pemain;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    public function index()
    {
        return view('jadwal.index', ['jadwals' => Jadwal::orderBy('tanggal')->get()]);
    }

    public function create()
    {
        return view('jadwal.create', ['jadwal' => new Jadwal]);
    }

    public function store(Request $request)
    {
        Jadwal::create($this->validasi($request));

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal)
    {
        return view('jadwal.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal)
    {
        return view('jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $jadwal->update($this->validasi($request));

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diubah.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_pertandingan' => ['required', 'string', 'max:150'],
            'cabang_olahraga' => ['required', Rule::in(Pemain::CABANG)],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required', 'date_format:H:i'],
            'lokasi' => ['required', 'string', 'max:150'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang.',
            'date' => ':attribute tidak valid.',
            'date_format' => ':attribute tidak valid.',
            'in' => ':attribute tidak valid.',
        ]);
    }
}