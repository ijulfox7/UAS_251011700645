@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h3 class="mb-4">Dashboard</h3>
<div class="card shadow-sm" style="max-width: 300px">
    <div class="card-body">
        <p class="text-muted mb-1">Total Pemain</p>
        <h2>{{ \App\Models\Pemain::count() }}</h2>
        <a href="{{ route('pemain.index') }}" class="btn btn-primary btn-sm">Lihat data</a>
    </div>
</div>
@endsection