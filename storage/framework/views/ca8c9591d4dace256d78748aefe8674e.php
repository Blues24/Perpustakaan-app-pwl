<?php $__env->startSection('title', 'Edit Buku'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Perbarui Data Buku</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card card-warning">
    <form action="<?php echo e(route('buku.update', $buku->kd_buku)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="card-body">
            <div class="form-group">
                <label for="kd_buku">Kode Buku (Tetap)</label>
                <input type="text" name="kd_buku" class="form-control" id="kd_buku" value="<?php echo e($buku->kd_buku); ?>" readonly>
            </div>
            <div class="form-group">
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" class="form-control" id="judul_buku" value="<?php echo e($buku->judul_buku); ?>" required>
            </div>
            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control" id="tahun_terbit" value="<?php echo e($buku->tahun_terbit); ?>" required>
            </div>
            <div class="form-group">
                <label for="kd_kategori">Kategori Pustaka</label>
                <select name="kd_kategori" class="form-control" id="kd_kategori" required>
                    <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kat->kd_kategori); ?>" <?php echo e($buku->kd_kategori == $kat->kd_kategori ? 'selected' : ''); ?>>
                            <?php echo e($kat->nama_kategori); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning">Perbarui Perubahan</button>
            <a href="<?php echo e(route('buku.index')); ?>" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('adminlte::page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /mnt/Raggedyman/Projects/Laravel/perpustakaan-app/resources/views/buku/edit.blade.php ENDPATH**/ ?>