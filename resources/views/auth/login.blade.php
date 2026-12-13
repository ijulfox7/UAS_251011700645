<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Panjat Tebing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background:
                linear-gradient(rgba(17, 24, 39, .6), rgba(124, 45, 18, .6)),
                url('{{ asset('images/bg-login.jpg') }}') center / cover no-repeat fixed,
                #7c2d12;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
    @php $modeUser = array_key_exists('email', session()->getOldInput()); @endphp
    <div class="container">
        <div class="card shadow-lg mx-auto" style="max-width: 400px">
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form id="form-admin" method="POST" action="{{ route('login') }}" class="{{ $modeUser ? 'd-none' : '' }}">
                    @csrf
                    <h4 class="text-center mb-4">Login Admin</h4>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Login</button>
                </form>

                <form id="form-user" method="POST" action="{{ route('login.user') }}" class="{{ $modeUser ? '' : 'd-none' }}">
                    @csrf
                    <h4 class="text-center mb-4">Login User</h4>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-success w-100">Login</button>
                </form>

                <button type="button" id="ganti" class="btn btn-outline-secondary w-100 mt-2">
                    {{ $modeUser ? 'Login sebagai Admin' : 'Login sebagai User' }}
                </button>
            </div>
        </div>
    </div>

    <script>
        const ganti = document.getElementById('ganti');
        ganti.addEventListener('click', () => {
            document.getElementById('form-admin').classList.toggle('d-none');
            const userTersembunyi = document.getElementById('form-user').classList.toggle('d-none');
            ganti.textContent = userTersembunyi ? 'Login sebagai User' : 'Login sebagai Admin';
        });
    </script>
</body>
</html>