<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'SIPS PRO'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand"><div class="brand-icon">S</div><div><h2>SIPS PRO</h2><span>Arsip Surat</span></div></div>
        <nav>
            <a class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">📊 Dashboard</a>
            <a class="<?php echo e(request()->is('surat/masuk*') ? 'active' : ''); ?>" href="<?php echo e(route('surat.index','masuk')); ?>">📥 Surat Masuk</a>
            <a class="<?php echo e(request()->is('surat/keluar*') ? 'active' : ''); ?>" href="<?php echo e(route('surat.index','keluar')); ?>">📤 Surat Keluar</a>
        </nav>
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="logout-form"><?php echo csrf_field(); ?><button>🚪 Logout</button></form>
    </aside>
    <main class="content">
        <header class="topbar"><div><h1><?php echo $__env->yieldContent('page_title'); ?></h1><p><?php echo $__env->yieldContent('page_subtitle','Kelola arsip surat dengan rapi dan mudah.'); ?></p></div><div class="user-chip">👤 <?php echo e(session('admin_name','Admin')); ?></div></header>
        <?php if(session('success')): ?><div class="alert success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if($errors->any()): ?><div class="alert danger"><?php echo e($errors->first()); ?></div><?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\sips-pro-laravel-lengkap-login\sips-pro-laravel-lengkap\resources\views/layouts/app.blade.php ENDPATH**/ ?>