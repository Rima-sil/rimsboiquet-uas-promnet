<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rima Flower Bouquet - Toko Bunga Terpercaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --pastel-pink: #FFD1DC;
            --pastel-purple: #E0BBE4;
            --pastel-blue: #D4E5F7;
            --pastel-green: #C7EECC;
            --pastel-yellow: #FFF9C4;
            --pastel-peach: #FFDAB9;
        }

        body {
            background: linear-gradient(135deg, var(--pastel-pink) 0%, var(--pastel-purple) 50%, var(--pastel-blue) 100%);
            min-height: 100vh;
        }

        .hero {
            padding: 100px 0;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .btn-custom {
            background: linear-gradient(135deg, var(--pastel-pink), var(--pastel-purple));
            border: none;
            color: #fff;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .category-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }

        .category-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <span style="color: var(--pastel-pink);">🌸</span> Rima Flower Bouquet
            </a>
            <div class="ms-auto">
                <div class="ms-auto">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-custom">Dashboard</a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="btn btn-custom">Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-custom">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Rima Flower Bouquet</h1>
            <p class="lead mb-5">Hadirkan Keindahan di Setiap Momen Spesial Anda</p>
            <a href="{{ route('register') }}" class="btn btn-custom btn-lg">Mulai Berbelanja</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">Tentang Kami</h2>
                    <p class="text-muted">
                        Rima Flower Bouquet adalah toko bunga terpercaya yang menyediakan berbagai macam rangkaian bunga
                        segar untuk berbagai acara spesial. Dengan pengalaman bertahun-tahun, kami berkomitmen
                        memberikan kualitas terbaik dan pelayanan yang memuaskan untuk setiap pelanggan.
                    </p>
                    <p class="text-muted">
                        Setiap buket kami dirangkai dengan penuh kasih sayang oleh florist profesional untuk
                        memastikan keindahan dan kesegaran bunga tetap terjaga hingga ke tangan Anda.
                    </p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=600" alt="Bunga"
                        class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Preview -->
    @if(count($categories) > 0)
        <section class="py-5" style="background: var(--pastel-yellow);">
            <div class="container">
                <h2 class="text-center fw-bold mb-5">Kategori Produk</h2>
                <div class="row g-4">
                    @foreach($categories as $category)
                        <div class="col-md-4">
                            <div class="category-card shadow">
                                @if($category->gambar_kategori)
                                    <img src="{{ asset('storage/' . $category->gambar_kategori) }}" class="category-img"
                                        alt="{{ $category->nama_kategori }}">
                                @else
                                    <div class="category-img" style="background: var(--pastel-pink);"></div>
                                @endif
                                <div class="p-4">
                                    <h5 class="fw-bold">{{ $category->nama_kategori }}</h5>
                                    <p class="text-muted small mb-0">{{ Str::limit($category->deskripsi_kategori, 80) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CTA Section -->
    <section class="py-5 bg-white text-center">
        <div class="container">
            <h2 class="fw-bold mb-4">Siap Memesan Bunga Impian Anda?</h2>
            <p class="text-muted mb-4">Daftar sekarang dan dapatkan pengalaman berbelanja yang menyenangkan!</p>
            <div>
                <div>
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-custom btn-lg me-3">Ke Dashboard</a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="btn btn-custom btn-lg me-3">Ke Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn btn-custom btn-lg me-3">Daftar Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Sudah Punya Akun?</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 bg-dark text-white text-center">
        <div class="container">
            <p class="mb-0">&copy; 2026 Rima Flower Bouquet. Semua Hak Dilindungi.</p>
            <p class="small mb-0">Jl. Bunga Indah No. 123, Jakarta | Telp: (021) 12345678</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>