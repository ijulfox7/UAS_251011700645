@extends('layouts.app')
@section('title', 'Jadwal Pertandingan')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Jadwal Pertandingan</h3>
    <div>
        <a href="{{ route('jadwal.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
    </div>
</div>
<div class="table-responsive bg-white p-3 shadow-sm rounded">
    <table id="tabel-jadwal" class="table table-bordered table-striped align-middle">
        <thead>
            <tr><th>ID</th><th>Pertandingan</th><th>Cabang</th><th>Tanggal</th><th>Waktu</th><th>Lokasi</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach ($jadwals as $j)
                <tr>
                    <td>{{ $j->id_jadwal }}</td>
                    <td>{{ $j->nama_pertandingan }}</td>
                    <td>{{ $j->cabang_olahraga }}</td>
                    <td data-order="{{ $j->tanggal->format('Y-m-d') }}">{{ $j->tanggal->format('d-m-Y') }}</td>
                    <td>{{ substr($j->waktu, 0, 5) }}</td>
                    <td>{{ $j->lokasi }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('jadwal.show', $j) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('jadwal.edit', $j) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="{{ route('jadwal.destroy', $j) }}" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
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
    new DataTable('#tabel-jadwal', {
        order: [[3, 'asc']],
        columnDefs: [{ targets: 6, orderable: false, searchable: false }],
        language: { search: 'Cari:', emptyTable: 'Belum ada data', zeroRecords: 'Data tidak ditemukan' }
    });
</script>
@endpush