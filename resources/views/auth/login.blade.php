<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login &mdash; {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:linear-gradient(135deg,#1e293b,#0d6efd); min-height:100vh; display:flex; align-items:center; }
        .login-card { max-width:420px; width:100%; border:0; border-radius:16px; box-shadow:0 20px 50px rgba(0,0,0,.25); }
    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-center">
            <div class="card login-card p-4">
                <div class="text-center mb-3">
                    <i class="bi bi-receipt-cutoff text-primary" style="font-size:2.5rem;"></i>
                    <h4 class="mt-2 mb-0">Invoice &amp; Budget</h4>
                    <p class="text-muted small">Admin Panel Sign In</p>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger py-2">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success py-2">{{ session('success') }}</div>
                @endif

                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" value="{{ old('email', 'admin@example.com') }}"
                                   class="form-control @error('email') is-invalid @enderror" required autofocus>
                        </div>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" value="password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                        </div>
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                    </button>
                </form>
                <p class="text-center text-muted small mt-3 mb-0">
                    Demo: admin@example.com / password
                </p>
            </div>
        </div>
    </div>
</body>
</html>
