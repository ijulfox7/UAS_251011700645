@extends('layouts.app')
@section('title', 'Tambah Pemain')
@section('content')
<h3>Tambah Pemain</h3>
<form method="POST" action="{{ route('pemain.store') }}" enctype="multipart/form-data">
    @include('pemain._form')
</form>
@endsection