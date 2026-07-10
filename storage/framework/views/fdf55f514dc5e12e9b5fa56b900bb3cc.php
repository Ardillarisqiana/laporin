<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Laporin - <?php echo $__env->yieldContent('title'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-link {
            transition: all 0.3s ease;
            display: block;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 8px;
            color: #4b5563;
        }
        .sidebar-link:hover {
            background-color: #2563ea;
            color: white;
        }
        .btn-primary {
            background-color: #2563ea;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- SIDEBAR -->
        <div class="w-64 bg-white shadow-lg">
            <div class="p-5 border-b">
                <h1 class="text-xl font-bold text-primary">Admin Laporin</h1>
                <p class="text-sm text-gray-500">Panel Administrator</p>
            </div>
            <nav class="p-4">
                <a href="<?php echo e(url('/admin/dashboard')); ?>" class="sidebar-link">
                    Beranda
                </a>
                <a href="<?php echo e(url('/admin/laporan')); ?>" class="sidebar-link">
                    Kelola Laporan
                </a>
                <form action="<?php echo e(url('/admin/logout')); ?>" method="POST" class="mt-4">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="sidebar-link w-full text-left text-red-600 hover:bg-red-600 hover:text-white">
                        Logout
                    </button>
                </form>
            </nav>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 overflow-auto">
            <div class="bg-white shadow-sm px-6 py-4 border-b">
                <h2 class="text-xl font-semibold"><?php echo $__env->yieldContent('title'); ?></h2>
            </div>
            <div class="p-6">
                <?php if(session('success')): ?>
                    <div class="bg-green-100 border border-green-500 text-green-800 p-4 rounded-xl mb-4">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="bg-red-100 border border-red-500 text-red-800 p-4 rounded-xl mb-4">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\laporin\resources\views/admin/layout.blade.php ENDPATH**/ ?>