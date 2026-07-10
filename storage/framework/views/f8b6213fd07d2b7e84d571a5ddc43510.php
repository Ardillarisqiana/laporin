<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Laporin - Sistem Pengaduan Konten Negatif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f3f4f6;
            font-size: 16px;
        }

        main {
            flex: 1;
        }

        .btn-primary {
            background-color: #2563ea;
            font-size: 18px;
            font-weight: bold;
            padding: 14px 28px;
            border-radius: 12px;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: scale(1.02);
        }

        /* TOMBOL CEK STATUS: background putih, font biru, border biru */
        .btn-cek-status {
            background-color: white;
            color: #2563ea;
            font-size: 18px;
            font-weight: bold;
            padding: 14px 28px;
            border-radius: 12px;
            border: 2px solid #2563ea;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }

        /* EFEK HOVER SAMA PERSIS DENGAN btn-primary */
        .btn-cek-status:hover {
            background-color: #1d4ed8;
            color: white;
            transform: scale(1.02);
            border-color: #1d4ed8;
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #1f2937;
            font-size: 18px;
            font-weight: bold;
            padding: 14px 28px;
            border-radius: 12px;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #d1d5db;
        }

        .text-primary {
            color: #2563ea;
        }
        .bg-primary {
            background-color: #2563ea;
        }

        /* ========== NAVIGASI ========== */
        .nav-container {
            display: flex;
            gap: 32px;
        }

        .nav-item {
            position: relative;
            text-decoration: none;
            font-size: 18px;
            font-weight: 500;
            color: #4b5563;
            padding: 8px 0;
            transition: all 0.3s ease;
        }

        .nav-item:hover {
            color: #2563ea;
            transform: translateY(-3px);
        }

        .nav-item:hover::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: #2563ea;
            border-radius: 2px;
        }

        .nav-active {
            color: #2563ea !important;
            font-weight: 700;
        }

        .nav-active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: #2563ea;
            border-radius: 2px;
        }

        .nav-active:hover {
            transform: none;
        }

        .card {
            border-radius: 24px;
            padding: 40px;
            background: white;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        input, select, textarea {
            font-size: 16px;
            padding: 14px 18px;
            border-radius: 12px;
            border: 1.5px solid #cbd5e1;
            width: 100%;
            transition: all 0.3s ease;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563ea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 234, 0.2);
        }

        label {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        h1 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 24px;
        }
        h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .text-helper {
            font-size: 13px;
            color: #6b7280;
            margin-top: 6px;
        }

        .detail-item {
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-label {
            font-weight: bold;
            font-size: 15px;
            width: 160px;
            display: inline-block;
        }
        .detail-value {
            font-size: 15px;
        }

        .feature-card {
            padding: 30px;
            border-radius: 20px;
            background: white;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.1);
        }
        .feature-number {
            width: 60px;
            height: 60px;
            font-size: 28px;
            font-weight: bold;
        }

        footer {
            background: white;
            border-top: 1px solid #e5e7eb;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            margin-top: auto;
        }

        .container-custom {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px;
            width: 100%;
        }

        .form-group {
            margin-bottom: 28px;
        }

        @media (max-width: 768px) {
            .card {
                padding: 24px;
            }
            .detail-label {
                width: 100%;
                display: block;
                margin-bottom: 6px;
            }
            .container-custom {
                padding: 0 16px;
            }
            .nav-container {
                gap: 16px;
            }
        }
    </style>
</head>
<body>
    <nav class="bg-white shadow-md py-3">
        <div class="container-custom mx-auto">
            <div class="flex flex-wrap justify-between items-center">
                <div>
                    <a href="<?php echo e(route('beranda')); ?>" class="text-2xl font-bold text-primary">
                        Laporin
                    </a>
                    <span class="text-sm text-gray-500 ml-2 hidden lg:inline">Lapor Konten Negatif ke Kominfo</span>
                </div>
                
                <div class="nav-container mt-2 md:mt-0">
                    <a href="<?php echo e(route('beranda')); ?>" class="nav-item <?php echo e(request()->routeIs('beranda') ? 'nav-active' : ''); ?>">
                        Beranda
                    </a>
                    <a href="<?php echo e(route('form')); ?>" class="nav-item <?php echo e(request()->routeIs('form') ? 'nav-active' : ''); ?>">
                        Laporkan
                    </a>
                    <a href="<?php echo e(route('status')); ?>" class="nav-item <?php echo e(request()->routeIs('status') ? 'nav-active' : ''); ?>">
                        Cek Status
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container-custom mx-auto py-8">
        <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-500 text-green-800 p-4 rounded-xl mb-6">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-red-100 border border-red-500 text-red-800 p-4 rounded-xl mb-6">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer>
        Laporin - Sistem Pengaduan Konten Negatif untuk Kominfo
    </footer>
</body>
</html><?php /**PATH C:\laragon\www\laporin\resources\views/layouts/app.blade.php ENDPATH**/ ?>