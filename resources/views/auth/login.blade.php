<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Rima Flower Bouquet</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --pastel-pink: #FFD1DC;
      --pastel-purple: #E0BBE4;
    }

    body {
      background: linear-gradient(135deg, var(--pastel-pink), var(--pastel-purple));
      min-height: 100vh;
      display: flex;
      align-items: center;
    }

    .login-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="login-card p-5">
          <h2 class="text-center fw-bold mb-4">Login</h2>
          <p class="text-center text-muted mb-4">Selamat datang kembali!</p>

          @if ($errors->any())
            <div class="alert alert-danger">
              @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
              @endforeach
            </div>
          @endif

          <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3"
              style="background: linear-gradient(135deg, var(--pastel-pink), var(--pastel-purple)); border: none;">
              Login
            </button>

            <p class="text-center mb-0">
              Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
            <p class="text-center">
              <a href="{{ route('landing') }}" class="text-muted small">Kembali ke Beranda</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>

</html>