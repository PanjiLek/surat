<?php $__env->startSection('title','Dashboard - SIPS PRO'); ?>
<?php $__env->startSection('page_title','Dashboard'); ?>
<?php $__env->startSection('page_subtitle','Ringkasan data pengarsipan surat masuk dan surat keluar.'); ?>
<?php $__env->startSection('content'); ?>
<div class="cards">
    <div class="card stat purple"><span>Surat Masuk</span><strong><?php echo e($totalMasuk); ?></strong><p>Total arsip surat masuk</p></div>
    <div class="card stat blue"><span>Surat Keluar</span><strong><?php echo e($totalKeluar); ?></strong><p>Total arsip surat keluar</p></div>
    <div class="card stat green"><span>Total Surat</span><strong><?php echo e($totalSurat); ?></strong><p>Semua arsip tersimpan</p></div>
</div>
<div class="panel">
    <div class="panel-head"><h3>Surat Terbaru</h3><a class="btn primary" href="<?php echo e(route('surat.index','masuk')); ?>">Tambah Surat</a></div>
    <table>
        <thead><tr><th>No</th><th>Jenis</th><th>Nomor</th><th>Perihal</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $suratTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td><td><span class="badge <?php echo e($s->jenis_surat); ?>"><?php echo e(ucfirst($s->jenis_surat)); ?></span></td><td><?php echo e($s->nomor_surat); ?></td><td><?php echo e($s->perihal); ?></td><td><?php echo e(date('d/m/Y', strtotime($s->tanggal_surat))); ?></td><td><a class="btn small" href="<?php echo e(route('surat.show',[$s->jenis_surat,$s->id])); ?>">Lihat</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="empty">Belum ada data surat.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sips-pro-laravel-lengkap-login\sips-pro-laravel-lengkap\resources\views/dashboard/index.blade.php ENDPATH**/ ?>