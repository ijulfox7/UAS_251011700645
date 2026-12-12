@extends('layouts.app')
@section('title', 'Detail Pemain')
@section('content')
<div class="card mx-auto" style="max-width: 400px">
    <img src="{{ asset('storage/'.$pemain->gambar) }}" class="card-img-top" alt="{{ $pemain->nama_pemain }}">
    <div class="card-body">
        <h4>{{ $pemain->nama_pemain }}</h4>
        <p>ID: {{ $pemain->id_pemain }}<br>
           Cabang: {{ $pemain->cabang_olahraga }}<br>
           Klub: {{ $pemain->klub }}<br>
           Usia: {{ $pemain->usia }} tahun</p>
        <a href="{{ route('pemain.index') }}" class="btn 
        btn-secondary">Kembali</a>
    </div>
</div>
@endsection