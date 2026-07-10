

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    <div class="card text-center" style="padding: 50px;">
        <h1 class="text-primary">Laporin</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Laporkan konten negatif yang Anda temukan di internet. 
            Kami akan meneruskan laporan Anda ke Kominfo untuk ditindaklanjuti.
        </p>

        <div class="grid md:grid-cols-3 gap-6 mt-8">
            <div class="feature-card">
                <div class="feature-number bg-primary rounded-full flex items-center justify-center text-white mb-4 mx-auto">
                    1
                </div>
                <h3 class="text-center">Temukan Konten Negatif</h3>
                <p class="text-gray-500 text-center">Judi online, hoax, pornografi, ujaran kebencian, penipuan</p>
            </div>

            <div class="feature-card">
                <div class="feature-number bg-primary rounded-full flex items-center justify-center text-white mb-4 mx-auto">
                    2
                </div>
                <h3 class="text-center">Laporkan Melalui Form</h3>
                <p class="text-gray-500 text-center">Isi data diri, URL konten, deskripsi, upload bukti</p>
            </div>

            <div class="feature-card">
                <div class="feature-number bg-primary rounded-full flex items-center justify-center text-white mb-4 mx-auto">
                    3
                </div>
                <h3 class="text-center">Dapatkan Kode Laporan</h3>
                <p class="text-gray-500 text-center">Gunakan kode laporan untuk cek status tindak lanjut</p>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="<?php echo e(route('form')); ?>" class="btn-primary text-white inline-block">
                BUAT LAPORAN
            </a>
            <a href="<?php echo e(route('status')); ?>" class="btn-cek-status inline-block">
                CEK STATUS LAPORAN
            </a>
        </div>
    </div>

    <div class="card" style="padding: 40px;">
        <h2 class="text-primary">Jenis Konten yang Bisa Dilaporkan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 mt-4">
            <div class="flex items-center py-2">
                <span class="w-3 h-3 bg-primary rounded-full mr-2"></span>
                <span>Judi Online / Slot</span>
            </div>
            <div class="flex items-center py-2">
                <span class="w-3 h-3 bg-primary rounded-full mr-2"></span>
                <span>Berita Hoax</span>
            </div>
            <div class="flex items-center py-2">
                <span class="w-3 h-3 bg-primary rounded-full mr-2"></span>
                <span>Konten Pornografi</span>
            </div>
            <div class="flex items-center py-2">
                <span class="w-3 h-3 bg-primary rounded-full mr-2"></span>
                <span>Ujaran Kebencian</span>
            </div>
            <div class="flex items-center py-2">
                <span class="w-3 h-3 bg-primary rounded-full mr-2"></span>
                <span>Penipuan / Scam</span>
            </div>
            <div class="flex items-center py-2">
                <span class="w-3 h-3 bg-primary rounded-full mr-2"></span>
                <span>Konten Ilegal Lainnya</span>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laporin\resources\views/beranda.blade.php ENDPATH**/ ?>