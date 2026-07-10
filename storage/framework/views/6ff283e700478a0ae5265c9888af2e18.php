

<?php $__env->startSection('title', 'Kelola Laporan'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-xl shadow">
    <div class="p-5 border-b">
        <h3 class="font-bold text-lg">Semua Laporan</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm">ID</th>
                    <th class="px-4 py-3 text-left text-sm">Kode</th>
                    <th class="px-4 py-3 text-left text-sm">Nama</th>
                    <th class="px-4 py-3 text-left text-sm">No HP</th>
                    <th class="px-4 py-3 text-left text-sm">Jenis</th>
                    <th class="px-4 py-3 text-left text-sm">Status</th>
                    <th class="px-4 py-3 text-left text-sm">Tanggal</th>
                    <th class="px-4 py-3 text-left text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b">
                    <td class="px-4 py-3 text-sm"><?php echo e($item->id); ?></td>
                    <td class="px-4 py-3 text-sm"><?php echo e($item->kode_laporan); ?></td>
                    <td class="px-4 py-3 text-sm"><?php echo e($item->nama); ?></td>
                    <td class="px-4 py-3 text-sm"><?php echo e($item->no_hp); ?></td>
                    <td class="px-4 py-3 text-sm"><?php echo e($item->jenis); ?></td>
                    <td class="px-4 py-3 text-sm">
                        <?php
                            $statusClass = [
                                'menunggu' => 'bg-yellow-500',
                                'diproses' => 'bg-blue-500',
                                'selesai' => 'bg-green-500',
                                'ditolak' => 'bg-red-500'
                            ][$item->status] ?? 'bg-gray-500';
                        ?>
                        <span class="<?php echo e($statusClass); ?> text-white text-xs px-2 py-1 rounded-full">
                            <?php echo e($item->status); ?>

                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm"><?php echo e($item->created_at->format('d/m/Y H:i')); ?></td>
                    <td class="px-4 py-3 text-sm">
                        <a href="<?php echo e(url('/admin/laporan/' . $item->id)); ?>" class="text-primary hover:underline">
                            Ubah Status
                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="px-4 py-3 text-center text-gray-500">Belum ada laporan</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">
        <?php echo e($laporan->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laporin\resources\views/admin/laporan.blade.php ENDPATH**/ ?>