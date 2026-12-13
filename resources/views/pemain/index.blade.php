@extends('layouts.app')
@section('title', 'Data Pemain')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Pemain</h3>
    <div>
    <a href="{{ route('pemain.pdf') }}" class="btn btn-danger">Export PDF</a>
    <a href="{{ route('pemain.create') }}" class="btn btn-primary">Tambah Pemain</a>
</div>
</div>
<div class="table-responsive bg-white p-3 shadow-sm rounded">
    <table id="tabel-pemain" class="table table-bordered 
        table-striped align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Cabang</th>
                <th>Klub</th>
                <th>Usia</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pemains as $p)
                <tr>
                    <td>{{ $p->id_pemain }}</td>
                    <td><img src="{{ asset('storage/'.$p->gambar) }}" alt="{{ $p->nama_pemain }}" width="60" height="60" class="rounded object-fit-cover"></td>
                    <td>{{ $p->nama_pemain }}</td>
                    <td>{{ $p->cabang_olahraga }}</td>
                    <td>{{ $p->klub }}</td>
                    <td>{{ $p->usia }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('pemain.show', $p) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('pemain.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="{{ route('pemain.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    new DataTable('#tabel-pemain', {
        columnDefs: [{ targets: [1, 6], orderable: false, searchable: false }],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(dari _MAX_ total data)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data'
        }
    });
</script>
@endpush