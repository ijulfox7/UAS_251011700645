<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kompetisi Panjat Tebing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        .hero { background: linear-gradient(135deg, #1f2937, #c2410c); }
        .foto { height: 260px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Panjat Tebing</a>
           @auth
                @can('admin')
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Logout ({{ auth()->user()->username }})</button>
                    </form>
                @endcan
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
            @endauth
        </div>
    </nav>

    <header class="hero text-white text-center py-5">
        <div class="container py-4">
            <h1 class="display-5 fw-bold">Kompetisi Panjat Tebing</h1>
            <p class="lead">Jadwal pertandingan dan profil para atlet</p>
            <a href="#jadwal" class="btn btn-light">Lihat Jadwal</a>
        </div>
    </header>

    <main class="container py-5">
        <section id="jadwal" class="mb-5">
            <h2 class="mb-3">Jadwal Mendatang</h2>
            <div class="table-responsive bg-white shadow-sm rounded">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr><th>Tanggal</th><th>Waktu</th><th>Pertandingan</th><th>Cabang</th><th>Lokasi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwals as $j)
                            <tr>
                                <td>{{ $j->tanggal->format('d-m-Y') }}</td>
                                <td>{{ substr($j->waktu, 0, 5) }}</td>
                                <td>{{ $j->nama_pertandingan }}</td>
                                <td>{{ $j->cabang_olahraga }}</td>
                                <td>{{ $j->lokasi }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Belum ada jadwal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="mb-3">Para Atlet</h2>
            <div class="mb-3 d-flex flex-wrap gap-2">
                <button class="btn btn-dark btn-sm filter active" data-filter="semua">Semua</button>
                @foreach (\App\Models\Pemain::CABANG as $cabang)
                    <button class="btn btn-outline-dark btn-sm filter" data-filter="{{ $cabang }}">{{ $cabang }}</button>
                @endforeach
            </div>
            <div class="row g-4">
                @forelse ($pemains as $p)
                    <div class="col-12 col-sm-6 col-lg-3 atlet" data-cabang="{{ $p->cabang_olahraga }}">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('storage/'.$p->gambar) }}" class="card-img-top foto" alt="{{ $p->nama_pemain }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $p->nama_pemain }}</h5>
                                <span class="badge text-bg-warning mb-2">{{ $p->cabang_olahraga }}</span>
                                <p class="card-text">ID: {{ $p->id_pemain }}<br>Klub: {{ $p->klub }}<br>Usia: {{ $p->usia }} tahun</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Belum ada data atlet.</p>
                @endforelse
            </div>
        </section>
    </main>

    <footer class="bg-dark text-white text-center py-3">UAS Rekayasa Web</footer>

    <script>
        const tombol = document.querySelectorAll('.filter');
        tombol.forEach(btn => btn.addEventListener('click', () => {
            tombol.forEach(b => {
                b.classList.toggle('btn-dark', b === btn);
                b.classList.toggle('active', b === btn);
                b.classList.toggle('btn-outline-dark', b !== btn);
            });
            document.querySelectorAll('.atlet').forEach(kartu => {
                const cocok = btn.dataset.filter === 'semua' || kartu.dataset.cabang === btn.dataset.filter;
                kartu.classList.toggle('d-none', !cocok);
            });
        }));
    </script>
</body>
</html>