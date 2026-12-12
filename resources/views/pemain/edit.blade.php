@extends('layouts.app')
@section('title', 'Edit Pemain')
@section('content')
<h3>Edit Pemain</h3>
<form method="POST" action="{{ route('pemain.update', $pemain) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('pemain._form')
</form>
@endsection