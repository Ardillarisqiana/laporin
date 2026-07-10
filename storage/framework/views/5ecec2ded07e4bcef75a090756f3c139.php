

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">
    <div class="card" style="padding: 50px;">
       <h1 class="text-primary text-center font-bold" style="font-size: 36px; margin-bottom: 40px; font-weight: 800;">Form Pengaduan Konten Negatif</h1>

        <?php if($errors->any()): ?>
            <div class="bg-red-100 border border-red-500 text-red-800 p-5 rounded-xl mb-8">
                <ul class="list-disc pl-5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li style="font-size: 16px;"><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('pengaduan.simpan')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="form-group" style="margin-bottom: 35px;">
                <label style="font-size: 20px; font-weight: 700; margin-bottom: 12px;">Nama Lengkap</label>
                <input type="text" name="nama" value="<?php echo e(old('nama')); ?>" 
                       placeholder="Contoh: Budi Santoso"
                       style="font-size: 18px; padding: 16px 20px; border-radius: 14px; width: 100%;"
                       required>
                <p class="text-helper mt-2" style="font-size: 15px;">Bisa menggunakan nama asli atau samaran</p>
            </div>

            <div class="form-group" style="margin-bottom: 35px;">
                <label style="font-size: 20px; font-weight: 700; margin-bottom: 12px;">Nomor Handphone</label>
                <input type="tel" name="no_hp" value="<?php echo e(old('no_hp')); ?>" 
                       placeholder="Contoh: 081234567890"
                       style="font-size: 18px; padding: 16px 20px; border-radius: 14px; width: 100%;"
                       required>
                <p class="text-helper mt-2" style="font-size: 15px;">Minimal 10 digit, maksimal 13 digit</p>
            </div>

            <div class="form-group" style="margin-bottom: 35px;">
                <label style="font-size: 20px; font-weight: 700; margin-bottom: 12px;">URL / Tautan Konten Negatif</label>
                <input type="url" name="url_konten" value="<?php echo e(old('url_konten')); ?>" 
                       placeholder="https://facebook.com/..."
                       style="font-size: 18px; padding: 16px 20px; border-radius: 14px; width: 100%;"
                       required>
            </div>

            <div class="form-group" style="margin-bottom: 35px;">
                <label style="font-size: 20px; font-weight: 700; margin-bottom: 12px;">Jenis Konten Negatif</label>
                <select name="jenis" style="font-size: 18px; padding: 16px 20px; border-radius: 14px; width: 100%;" required>
                    <option value="">-- Pilih jenis konten --</option>
                    <option value="judi_online">Judi Online / Slot</option>
                    <option value="hoax">Berita Hoax / Misinformasi</option>
                    <option value="pornografi">Pornografi / Konten Dewasa</option>
                    <option value="ujaran_kebencian">Ujaran Kebencian / SARA</option>
                    <option value="penipuan">Penipuan / Scam</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 35px;">
                <label style="font-size: 20px; font-weight: 700; margin-bottom: 12px;">Deskripsi</label>
                <textarea name="deskripsi" rows="5" 
                          placeholder="Jelaskan konten negatif tersebut (opsional)"
                          style="font-size: 18px; padding: 16px 20px; border-radius: 14px; width: 100%;"><?php echo e(old('deskripsi')); ?></textarea>
                <p class="text-helper mt-2" style="font-size: 15px;">Opsional, maksimal 500 karakter</p>
            </div>

            <div class="form-group" style="margin-bottom: 40px;">
                <label style="font-size: 20px; font-weight: 700; margin-bottom: 12px;">Bukti Screenshot</label>
                <input type="file" name="bukti" accept="image/jpeg,image/png"
                       style="font-size: 16px; padding: 14px 18px; border-radius: 14px; width: 100%;">
                <p class="text-helper mt-2" style="font-size: 15px;">Format JPG atau PNG, maksimal 2MB</p>
            </div>

            <button type="submit" class="btn-primary text-white w-full" style="font-size: 22px; padding: 18px 28px; border-radius: 16px; font-weight: bold;">
                KIRIM LAPORAN
            </button>
        </form>

        <div class="text-center text-helper mt-8 pt-5 border-t" style="font-size: 15px;">
            Laporan akan diteruskan ke Kominfo untuk ditindaklanjuti
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laporin\resources\views/form.blade.php ENDPATH**/ ?>