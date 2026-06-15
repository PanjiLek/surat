<?php $__env->startSection('title', 'Surat '.ucfirst($jenis).' - SIPS PRO'); ?>
<?php $__env->startSection('page_title', 'Surat '.ucfirst($jenis)); ?>
<?php $__env->startSection('page_subtitle', $jenis == 'masuk' ? 'Kelola data surat masuk dan file arsipnya.' : 'Kelola data surat keluar dan file arsipnya.'); ?>
<?php $__env->startSection('content'); ?>
<div class="grid-two">
    <div class="panel form-panel">
        <h3>Tambah Surat <?php echo e(ucfirst($jenis)); ?></h3>
        <form method="POST" action="<?php echo e(route('surat.store',$jenis)); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <label>Nomor Surat</label><input name="nomor_surat" required placeholder="Contoh: 001/SP/VI/2026">
            <label>Tanggal Surat</label><input type="date" name="tanggal_surat" required>
            <label><?php echo e($jenis == 'masuk' ? 'Asal Surat' : 'Tujuan Surat'); ?></label><input name="asal_tujuan" required placeholder="Nama instansi/orang">
            <label>Perihal</label><input name="perihal" required placeholder="Perihal surat">
            <label>Keterangan</label><textarea name="keterangan" rows="3" placeholder="Catatan tambahan"></textarea>
            <label>Upload File Surat</label><input type="file" name="file_surat" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
            <button class="btn primary full">Simpan Surat</button>
        </form>
    </div>
    <div class="panel">
        <div class="panel-head"><h3>Daftar Surat <?php echo e(ucfirst($jenis)); ?></h3><span class="count"><?php echo e($surats->count()); ?> data</span></div>
        <table>
            <thead><tr><th>No</th><th>Nomor</th><th>Perihal</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $surats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td><td><?php echo e($s->nomor_surat); ?></td><td><?php echo e($s->perihal); ?></td><td><?php echo e(date('d/m/Y', strtotime($s->tanggal_surat))); ?></td>
                    <td class="actions"><a class="btn small" href="<?php echo e(route('surat.show',[$jenis,$s->id])); ?>">Lihat</a><a class="btn small warning" href="<?php echo e(route('surat.edit',[$jenis,$s->id])); ?>">Edit</a><a class="btn small success" href="<?php echo e(route('surat.print',[$jenis,$s->id])); ?>" target="_blank">Print</a><form method="POST" action="<?php echo e(route('surat.destroy',[$jenis,$s->id])); ?>" onsubmit="return confirm('Hapus surat ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn small danger">Hapus</button></form></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="empty">Belum ada data surat <?php echo e($jenis); ?>.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sips-pro-laravel-lengkap-login\sips-pro-laravel-lengkap\resources\views/surat/index.blade.php ENDPATH**/ ?>