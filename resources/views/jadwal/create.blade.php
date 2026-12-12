@extends('layouts.app')
@section('title', 'Tambah Jadwal')
@section('content')
<h3>Tambah Jadwal</h3>
<form method="POST" action="{{ route('jadwal.store') }}">
    @include('jadwal._form')
</form>
@endsection