

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">
    <div class="card" style="padding: 50px;">
        <h1 class="text-primary text-center" style="font-size: 36px; margin-bottom: 40px;">Cek Status Laporan</h1>

        <!-- FORM PENCARIAN - JARAK DIPERBESAR -->
        <div class="mb-10">
            <form action="<?php echo e(route('status.cari')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="flex flex-col sm:flex-row gap-5">
                    <input type="text" name="kode_laporan" 
                           placeholder="Masukkan kode laporan (contoh: LAP-XXXXXXXXXX)"
                           class="flex-1"
                           style="font-size: 20px; padding: 18px 24px; border-radius: 16px;"
                           value="<?php echo e(request('kode_laporan') ?? ($laporan->kode_laporan ?? '')); ?>">
                    <button type="submit" class="btn-primary text-white whitespace-nowrap" style="font-size: 20px; padding: 18px 40px; border-radius: 16px;">
                        CARI
                    </button>
                </div>
                <p class="text-helper mt-4" style="font-size: 16px;">Masukkan kode laporan yang Anda terima saat mengirim pengaduan</p>
            </form>
        </div>

        <?php if(isset($laporan)): ?>
            <!-- DETAIL LAPORAN - DIPERBESAR DAN DI BOLD -->
            <div class="border-t pt-8 mt-6" style="border-top-width: 2px;">
                <h2 class="font-bold mb-8 text-primary" style="font-size: 32px;">Detail Laporan</h2>

                <div class="detail-item" style="margin-bottom: 28px; padding-bottom: 20px;">
                    <div class="detail-label" style="font-size: 20px; font-weight: 800; width: 200px;">Kode Laporan</div>
                    <div class="detail-value font-mono font-bold text-primary" style="font-size: 22px;"><?php echo e($laporan->kode_laporan); ?></div>
                </div>

                <div class="detail-item" style="margin-bottom: 28px; padding-bottom: 20px;">
                    <div class="detail-label" style="font-size: 20px; font-weight: 800; width: 200px;">Tanggal Lapor</div>
                    <div class="detail-value" style="font-size: 20px; font-weight: 600;"><?php echo e($laporan->created_at->format('d/m/Y H:i')); ?></div>
                </div>

                <div class="detail-item" style="margin-bottom: 28px; padding-bottom: 20px;">
                    <div class="detail-label" style="font-size: 20px; font-weight: 800; width: 200px;">Nama Pelapor</div>
                    <div class="detail-value" style="font-size: 20px; font-weight: 600;"><?php echo e($laporan->nama); ?></div>
                </div>

                <div class="detail-item" style="margin-bottom: 28px; padding-bottom: 20px;">
                    <div class="detail-label" style="font-size: 20px; font-weight: 800; width: 200px;">Nomor HP</div>
                    <div class="detail-value" style="font-size: 20px; font-weight: 600;"><?php echo e($laporan->no_hp); ?></div>
                </div>

                <div class="detail-item" style="margin-bottom: 28px; padding-bottom: 20px;">
                    <div class="detail-label" style="font-size: 20px; font-weight: 800; width: 200px;">Jenis Konten</div>
                    <div class="detail-value" style="font-size: 20px; font-weight: 600;">
                        <?php switch($laporan->jenis):
                            case ('judi_online'): ?> Judi Online / Slot <?php break; ?>
                            <?php case ('hoax'): ?> Berita Hoax <?php break; ?>
                            <?php case ('pornografi'): ?> Pornografi <?php break; ?>
                            <?php case ('ujaran_kebencian'): ?> Ujaran Kebencian <?php break; ?>
                            <?php case ('penipuan'): ?> Penipuan <?php break; ?>
                            <?php default: ?> Lainnya
                        <?php endswitch; ?>
                    </div>
                </div>

                <div class="detail-item" style="margin-bottom: 28px; padding-bottom: 20px;">
                    <div class="detail-label" style="font-size: 20px; font-weight: 800; width: 200px;">URL Konten</div>
                    <div class="detail-value break-all" style="font-size: 18px; font-weight: 500;">
                        <a href="<?php echo e($laporan->url_konten); ?>" target="_blank" class="text-primary hover:underline">
                            <?php echo e($laporan->url_konten); ?>

                        </a>
                    </div>
                </div>

                <?php if($laporan->deskripsi): ?>
                <div class="detail-item" style="margin-bottom: 28px; padding-bottom: 20px;">
                    <div class="detail-label" style="font-size: 20px; font-weight: 800; width: 200px;">Deskripsi</div>
                    <div class="detail-value" style="font-size: 20px; font-weight: 500;"><?php echo e($laporan->deskripsi); ?></div>
                </div>
                <?php endif; ?>

                <div class="detail-item" style="margin-bottom: 28px; padding-bottom: 20px;">
                    <div class="detail-label" style="font-size: 20px; font-weight: 800; width: 200px;">Status</div>
                    <div class="detail-value" style="font-size: 20px;">
                        <?php
                            $statusColor = [
                                'menunggu' => 'bg-yellow-500',
                                'diproses' => 'bg-blue-500',
                                'selesai' => 'bg-green-500',
                                'ditolak' => 'bg-red-500'
                            ][$laporan->status] ?? 'bg-gray-500';

                            $statusText = [
                                'menunggu' => 'Menunggu Verifikasi',
                                'diproses' => 'Sedang Diproses',
                                'selesai' => 'Selesai Ditindak',
                                'ditolak' => 'Ditolak'
                            ][$laporan->status] ?? $laporan->status;
                        ?>
                        <span class="text-white text-lg px-5 py-2 rounded-full inline-block <?php echo e($statusColor); ?>" style="font-weight: 600;">
                            <?php echo e($statusText); ?>

                        </span>
                    </div>
                </div>

                <?php if($laporan->catatan_admin): ?>
                    <div class="detail-item" style="margin-bottom: 28px; padding-bottom: 20px;">
                        <div class="detail-label" style="font-size: 20px; font-weight: 800; width: 200px;">Catatan Admin</div>
                        <div class="detail-value" style="font-size: 20px; font-weight: 500;"><?php echo e($laporan->catatan_admin); ?></div>
                    </div>
                <?php endif; ?>
            </div>
        <?php elseif(request()->has('kode_laporan')): ?>
            <div class="bg-yellow-50 border-2 border-yellow-500 text-yellow-800 p-6 rounded-xl text-center">
                <p class="text-xl font-semibold">Kode laporan tidak ditemukan. Silahkan coba lagi.</p>
            </div>
        <?php endif; ?>

        <div class="mt-10 text-center text-helper pt-6 border-t" style="font-size: 15px; border-top-width: 2px;">
            Simpan kode laporan Anda untuk mengecek perkembangan tindak lanjut
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laporin\resources\views/cek-status.blade.php ENDPATH**/ ?>