@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
@csrf
<div class="mb-3">
    <label class="form-label">Nama Pertandingan</label>
    <input type="text" name="nama_pertandingan" class="form-control" value="{{ old('nama_pertandingan', $jadwal->nama_pertandingan) }}">
</div>
<div class="mb-3">
    <label class="form-label">Cabang Olahraga</label>
    <select name="cabang_olahraga" class="form-select">
        <option value="">-- Pilih --</option>
        @foreach (\App\Models\Pemain::CABANG as $cabang)
            <option value="{{ $cabang }}" @selected(old('cabang_olahraga', $jadwal->cabang_olahraga) === $cabang)>{{ $cabang }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $jadwal->tanggal?->format('Y-m-d')) }}">
</div>
<div class="mb-3">
    <label class="form-label">Waktu</label>
    <input type="time" name="waktu" class="form-control" value="{{ old('waktu', substr($jadwal->waktu ?? '', 0, 5)) }}">
</div>
<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $jadwal->lokasi) }}">
</div>
<button class="btn btn-success">Simpan</button>
<a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>