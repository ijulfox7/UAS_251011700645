@extends('layouts.app')
@section('title', 'Edit Jadwal')
@section('content')
<h3>Edit Jadwal</h3>
<form method="POST" action="{{ route('jadwal.update', $jadwal) }}">
    @method('PUT')
    @include('jadwal._form')
</form>
@endsection