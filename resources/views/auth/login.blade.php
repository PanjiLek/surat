<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPS PRO</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="logo-box">S</div>
        <h1>SIPS PRO</h1>
        <p>Sistem Informasi Pengarsipan Surat</p>
        @if(session('error'))<div class="alert danger">{{ session('error') }}</div>@endif
        @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('login.process') }}">
            @csrf
            <label>Email Admin</label>
            <input type="email" name="email" value="{{ old('email', 'admin@sipspro.test') }}" required>
            <label>Password</label>
            <input type="password" name="password" value="admin123" required>
            <button class="btn primary full">Masuk Dashboard</button>
        </form>
        <small>Default login: admin@sipspro.test / admin123</small>
    </div>
</body>
</html>
