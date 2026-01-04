<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - Rima Flower Bouquet</title>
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
      padding: 40px 0;
    }

    .register-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="register-card p-5">
          <h2 class="text-center fw-bold mb-4">Daftar Akun Baru</h2>
          <p class="text-center text-muted mb-4">Bergabunglah dengan kami!</p>

          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required minlength="8">
              <small class="text-muted">Minimal 8 karakter</small>
            </div>

            <div class="mb-3">
              <label class="form-label">Konfirmasi Password</label>
              <input type="password" name="password_confirmation" class="form-control" required minlength="8">
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3"
              style="background: linear-gradient(135deg, var(--pastel-pink), var(--pastel-purple)); border: none;">
              Daftar
            </button>

            <p class="text-center mb-0">
              Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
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