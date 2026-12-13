<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class PemainController extends Controller
{
    public function index()
    {
        return view('pemain.index', ['pemains' => Pemain::latest()->get()]);
    }

    public function create()
    {
        return view('pemain.create', ['pemain' => new Pemain]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $data['gambar'] = $request->file('gambar')->store('pemain', 'public');
        Pemain::create($data);

        return redirect()->route('pemain.index')->with('success', 'Data pemain berhasil ditambahkan.');
    }

    public function show(Pemain $pemain)
    {
        return view('pemain.show', compact('pemain'));
    }

    public function edit(Pemain $pemain)
    {
        return view('pemain.edit', compact('pemain'));
    }

    public function pdf()
{
    $pemains = Pemain::orderBy('id_pemain')->get();

    return Pdf::loadView('pdf.pemain', compact('pemains'))
        ->setPaper('a4', 'portrait')
        ->download('laporan-data-pemain.pdf');
}

    public function update(Request $request, Pemain $pemain)
    {
        $data = $this->validasi($request, false);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($pemain->gambar);
            $data['gambar'] = $request->file('gambar')->store('pemain', 'public');
        }

        $pemain->update($data);

        return redirect()->route('pemain.index')->with('success', 'Data pemain berhasil diubah.');
    }

    public function destroy(Pemain $pemain)
    {
        Storage::disk('public')->delete($pemain->gambar);
        $pemain->delete();

        return redirect()->route('pemain.index')->with('success', 'Data pemain berhasil dihapus.');
    }

    private function validasi(Request $request, bool $baru): array
    {
        return $request->validate([
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_pemain' => ['required', 'string', 'max:100'],
            'cabang_olahraga' => ['required', Rule::in(Pemain::CABANG)],
            'klub' => ['required', 'string', 'max:100'],
            'usia' => ['required', 'integer', 'between:5,80'],
        ], [
            'required' => ':attribute wajib diisi.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat jpg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'max' => ':attribute terlalu panjang.',
            'integer' => ':attribute harus berupa angka.',
            'between' => ':attribute harus antara :min dan :max.',
            'in' => ':attribute tidak valid.',
        ]);
    }
}