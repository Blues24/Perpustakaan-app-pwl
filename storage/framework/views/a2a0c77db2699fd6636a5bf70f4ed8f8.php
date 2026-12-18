<?php $__env->startSection('title', 'Daftar Buku'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Sistem Manajemen Data Buku</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <a href="<?php echo e(route('buku.create')); ?>" class="btn btn-primary btn-sm">Tambah Buku Baru</a>
    </div>
    <div class="card-body">
        <table id="tabel-buku" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Tahun Terbit</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $buku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($item->kd_buku); ?></td>
                    <td><?php echo e($item->judul_buku); ?></td>
                    <td><?php echo e($item->tahun_terbit); ?></td>
                    <td><?php echo e($item->nama_kategori); ?></td>
                    <td>
                        <a href="<?php echo e(route('buku.edit', $item->kd_buku)); ?>" class="btn btn-warning btn-xs">Edit</a>
                        <form action="<?php echo e(route('buku.destroy', $item->kd_buku)); ?>" method="POST" style="display:inline-block;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script>
    $(document).ready(function() {
        $('#tabel-buku').DataTable();
    });
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('adminlte::page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /mnt/Raggedyman/Projects/Laravel/perpustakaan-app/resources/views/buku/index.blade.php ENDPATH**/ ?>