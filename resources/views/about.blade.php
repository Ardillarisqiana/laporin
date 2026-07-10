<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Laporin - Sistem Pengaduan Konten Negatif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* TAMPILAN BESAR UNTUK SEMUA USIA */
        
        /* Buat footer selalu di bawah */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-size: 20px;
            line-height: 1.6;
        }
        
        main {
            flex: 1;
        }
        
        /* Ukuran font lebih besar */
        body {
            font-size: 20px;
        }
        
        /* Tombol utama */
        .btn-primary {
            background-color: #2563ea;
            font-size: 22px;
            font-weight: bold;
            padding: 16px 28px;
            border-radius: 16px;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: scale(1.02);
        }
        
        /* Tombol sekunder */
        .btn-secondary {
            background-color: #e5e7eb;
            color: #1f2937;
            font-size: 20px;
            font-weight: 600;
            padding: 14px 24px;
            border-radius: 16px;
        }
        .btn-secondary:hover {
            background-color: #d1d5db;
        }
        
        /* Warna utama */
        .text-primary {
            color: #2563ea;
        }
        .border-primary {
            border-color: #2563ea;
        }
        .bg-primary {
            background-color: #2563ea;
        }
        
        /* Navigasi */
        .nav-link {
            transition: all 0.3s ease;
            padding-bottom: 8px;
            font-size: 20px;
            font-weight: 500;
        }
        .nav-link:hover {
            color: #2563ea;
        }
        .nav-active {
            color: #2563ea;
            border-bottom: 3px solid #2563ea;
            font-weight: 700;
        }
        
        /* Input form */
        input, select, textarea {
            font-size: 20px !important;
            padding: 16px 18px !important;
            border-radius: 14px !important;
            border: 2px solid #cbd5e1;
            background-color: white;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: #2563ea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 234, 0.3);
        }
        
        /* Label form */
        label {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            display: block;
            color: #1f2937;
        }
        
        /* Card / Kotak putih */
        .card {
            border-radius: 24px;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1);
            padding: 32px;
            background: white;
        }
        
        /* Judul halaman */
        h1 {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 28px;
        }
        
        h2 {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 24px;
        }
        
        h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 18px;
        }
        
        /* Teks bantuan */
        .text-helper {
            font-size: 16px;
            color: #6b7280;
            margin-top: 8px;
        }
        
        /* Pesan sukses/error */
        .alert {
            padding: 20px 24px;
            border-radius: 16px;
            font-size: 18px;
            margin-bottom: 24px;
        }
        
        /* Detail laporan */
        .detail-item {
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-label {
            font-weight: 700;
            width: 160px;
            display: inline-block;
            color: #4b5563;
            font-size: 18px;
        }
        .detail-value {
            font-size: 19px;
        }
        
        /* Footer */
        footer {
            font-size: 16px;
            padding: 24px;
            background-color: white;
            border-top: 1px solid #e5e7eb;
            margin-top: auto;
        }
        
        /* Feature card */
        .feature-card {
            padding: 28px;
            border-radius: 20px;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.15);
        }
        .feature-number {
            width: 56px;
            height: 56px;
            font-size: 28px;
            font-weight: bold;
        }
        
        /* Container */
        .container-custom {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        /* Responsif HP */
        @media (max-width: 768px) {
            body {
                font-size: 18px;
            }
            h1 {
                font-size: 30px;
            }
            h2 {
                font-size: 24px;
            }
            .detail-label {
                width: 100%;
                display: block;
                margin-bottom: 8px;
            }
            .container-custom {
                padding: 0 16px;
            }
            .card {
                padding: 20px;
            }
            input, select, textarea {
                font-size: 18px !important;
                padding: 14px 16px !important;
            }
            .btn-primary {
                font-size: 18px;
                padding: 14px 20px;
            }
        }
    </style>
</head>
<body>
    <nav class="bg-white shadow-md py-3">
        <div class="container-custom mx-auto">
            <div class="flex flex-wrap justify-between items-center">
                <div class="mb-2 md:mb-0">
                    <a href="{{ route('beranda') }}" class="text-3xl font-bold text-primary transition duration-300 hover:opacity-80">
                        Laporin
                    </a>
                    <span class="text-base text-gray-500 ml-2 hidden sm:inline">Lapor Konten Negatif ke Kominfo</span>
                </div>
                <div class="flex flex-wrap gap-5 md:gap-7">
                    <a href="{{ route('beranda') }}" class="text-gray-700 nav-link {{ request()->routeIs('beranda') ? 'nav-active' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('form') }}" class="text-gray-700 nav-link {{ request()->routeIs('form') ? 'nav-active' : '' }}">
                        Laporkan
                    </a>
                    <a href="{{ route('status') }}" class="text-gray-700 nav-link {{ request()->routeIs('status') ? 'nav-active' : '' }}">
                        Cek Status
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <main class="container-custom mx-auto py-8 md:py-10">
        @if(session('success'))
            <div class="alert bg-green-100 border border-green-400 text-green-800">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert bg-red-100 border border-red-400 text-red-800">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </main>
    
    <footer>
        <div class="container-custom text-center">
            Laporin - Sistem Pengaduan Konten Negatif untuk Kominfo
        </div>
    </footer>
</body>
</html>