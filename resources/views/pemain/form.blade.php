@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@csrf
<div class="mb-3">
    <label class="form-label">Gambar (maks. 2 MB)</label>
    <input type="file" name="gambar" class="form-control" accept="image/*">
</div>
<div class="mb-3">
    <label class="form-label">Nama Pemain</label>
    <input type="text" name="nama_pemain" class="form-control" value="{{ old('nama_pemain', $pemain->nama_pemain) }}">
</div>
<div class="mb-3">
    <label class="form-label">Cabang Olahraga</label>
    <select name="cabang_olahraga" class="form-select">
        <option value="">-- Pilih --</option>
        @foreach (\App\Models\Pemain::CABANG as $cabang)
            <option value="{{ $cabang }}" @selected(old('cabang_olahraga', $pemain->cabang_olahraga) === $cabang)>{{ $cabang }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Klub</label>
    <input type="text" name="klub" class="form-control" value="{{ old('klub', $pemain->klub) }}">
</div>
<div class="mb-3">
    <label class="form-label">Usia</label>
    <input type="number" name="usia" class="form-control" value="{{ old('usia', $pemain->usia) }}">
</div>
<button class="btn btn-success">Simpan</button>
<a href="{{ route('pemain.index') }}" class="btn btn-secondary">Batal</a>