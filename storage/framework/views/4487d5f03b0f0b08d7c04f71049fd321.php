<?php $__env->startSection('title', 'Tambah Buku'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Tambah Koleksi Buku</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card card-primary">
    <form action="<?php echo e(route('buku.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="card-body">
            <div class="form-group">
                <label for="kd_buku">Kode Buku</label>
                <input type="text" name="kd_buku" class="form-control" id="kd_buku" required>
            </div>
            <div class="form-group">
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" class="form-control" id="judul_buku" required>
            </div>
            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control" id="tahun_terbit" required>
            </div>
            <div class="form-group">
                <label for="kd_kategori">Kategori Pustaka</label>
                <select name="kd_kategori" class="form-control" id="kd_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kat->kd_kategori); ?>"><?php echo e($kat->nama_kategori); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="<?php echo e(route('buku.index')); ?>" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('adminlte::page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /mnt/Raggedyman/Projects/Laravel/perpustakaan-app/resources/views/buku/create.blade.php ENDPATH**/ ?>