@extends('layouts.app')
@section('title', 'Detail Jadwal')
@section('content')
<div class="card" style="max-width: 500px">
    <div class="card-body">
        <h4>{{ $jadwal->nama_pertandingan }}</h4>
        <p>Cabang: {{ $jadwal->cabang_olahraga }}<br>
           Tanggal: {{ $jadwal->tanggal->format('d-m-Y') }}<br>
           Waktu: {{ substr($jadwal->waktu, 0, 5) }}<br>
           Lokasi: {{ $jadwal->lokasi }}</p>
        <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection