<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPS PRO</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="logo-box">S</div>
        <h1>SIPS PRO</h1>
        <p>Sistem Informasi Pengarsipan Surat</p>
        <?php if(session('error')): ?><div class="alert danger"><?php echo e(session('error')); ?></div><?php endif; ?>
        <?php if(session('success')): ?><div class="alert success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <form method="POST" action="<?php echo e(route('login.process')); ?>">
            <?php echo csrf_field(); ?>
            <label>Email Admin</label>
            <input type="email" name="email" value="<?php echo e(old('email', 'admin@sipspro.test')); ?>" required>
            <label>Password</label>
            <input type="password" name="password" value="admin123" required>
            <button class="btn primary full">Masuk Dashboard</button>
        </form>
        <small>Default login: admin@sipspro.test / admin123</small>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\sips-pro-laravel-lengkap-login\sips-pro-laravel-lengkap\resources\views/auth/login.blade.php ENDPATH**/ ?>