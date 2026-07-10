

<?php $__env->startSection('title', 'Ubah Status Laporan'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-xl shadow max-w-3xl mx-auto">
    <div class="p-5 border-b">
        <h3 class="font-bold text-lg">Detail Laporan</h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="text-gray-500 text-sm">Kode Laporan</label>
                <p class="font-bold"><?php echo e($laporan->kode_laporan); ?></p>
            </div>
            <div>
                <label class="text-gray-500 text-sm">Tanggal Lapor</label>
                <p><?php echo e($laporan->created_at->format('d/m/Y H:i')); ?></p>
            </div>
            <div>
                <label class="text-gray-500 text-sm">Nama Pelapor</label>
                <p><?php echo e($laporan->nama); ?></p>
            </div>
            <div>
                <label class="text-gray-500 text-sm">Nomor HP</label>
                <p><?php echo e($laporan->no_hp); ?></p>
            </div>
            <div>
                <label class="text-gray-500 text-sm">Jenis Konten</label>
                <p><?php echo e($laporan->jenis); ?></p>
            </div>
            <div>
                <label class="text-gray-500 text-sm">URL Konten</label>
                <p class="break-all"><a href="<?php echo e($laporan->url_konten); ?>" target="_blank" class="text-primary"><?php echo e($laporan->url_konten); ?></a></p>
            </div>
            <div class="col-span-2">
                <label class="text-gray-500 text-sm">Deskripsi</label>
                <p><?php echo e($laporan->deskripsi ?? '-'); ?></p>
            </div>
            <?php if($laporan->bukti): ?>
            <div class="col-span-2">
                <label class="text-gray-500 text-sm">Bukti Screenshot</label>
                <div class="mt-2">
                    <img src="<?php echo e(asset('storage/' . $laporan->bukti)); ?>" class="max-w-sm rounded-lg border">
                </div>
            </div>
            <?php endif; ?>
        </div>

        <form action="<?php echo e(url('/admin/laporan/' . $laporan->id . '/status')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-4">
                <label class="block font-semibold mb-2">Status Laporan</label>
                <select name="status" class="w-full px-4 py-3 border rounded-xl">
                    <option value="menunggu" <?php echo e($laporan->status == 'menunggu' ? 'selected' : ''); ?>>Menunggu Verifikasi</option>
                    <option value="diproses" <?php echo e($laporan->status == 'diproses' ? 'selected' : ''); ?>>Sedang Diproses</option>
                    <option value="selesai" <?php echo e($laporan->status == 'selesai' ? 'selected' : ''); ?>>Selesai Ditindak</option>
                    <option value="ditolak" <?php echo e($laporan->status == 'ditolak' ? 'selected' : ''); ?>>Ditolak</option>
                </select>
            </div>
            <div class="mb-6">
                <label class="block font-semibold mb-2">Catatan Admin (Opsional)</label>
                <textarea name="catatan_admin" rows="3" class="w-full px-4 py-3 border rounded-xl" placeholder="Tulis catatan untuk pelapor..."><?php echo e($laporan->catatan_admin); ?></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-primary text-white px-6 py-3 rounded-xl font-semibold">
                    SIMPAN PERUBAHAN
                </button>
                <a href="<?php echo e(url('/admin/laporan')); ?>" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-xl font-semibold text-center">
                    KEMBALI
                </a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laporin\resources\views/admin/edit-status.blade.php ENDPATH**/ ?>