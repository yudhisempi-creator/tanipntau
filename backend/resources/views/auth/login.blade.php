<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TaniPantau</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; min-height: 100vh; }
        .login-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; margin: auto; }
        .btn-success { background-color: #198754; border: none; padding: 12px; }
    </style>
</head>
<body>
    <div class="login-card bg-white p-4">
        <div class="text-center mb-4">
            <h2 class="text-success fw-bold">TaniPantau</h2>
            <p class="text-muted">Silakan login untuk mengelola data</p>
        </div>
        
        @if($errors->any())
            <div class="alert alert-danger small py-2">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="admin@example.com" value="{{ old('email') }}" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-bold">Login Sekarang</button>
        </form>
        
        <div class="text-center mt-4">
            <small class="text-muted">Gunakan akun Admin atau Petugas</small>
        </div>
    </div>
</body>
</html>
