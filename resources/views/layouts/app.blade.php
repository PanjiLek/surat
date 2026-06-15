<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPS PRO')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand"><div class="brand-icon">S</div><div><h2>SIPS PRO</h2><span>Arsip Surat</span></div></div>
        <nav>
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">📊 Dashboard</a>
            <a class="{{ request()->is('surat/masuk*') ? 'active' : '' }}" href="{{ route('surat.index','masuk') }}">📥 Surat Masuk</a>
            <a class="{{ request()->is('surat/keluar*') ? 'active' : '' }}" href="{{ route('surat.index','keluar') }}">📤 Surat Keluar</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="logout-form">@csrf<button>🚪 Logout</button></form>
    </aside>
    <main class="content">
        <header class="topbar"><div><h1>@yield('page_title')</h1><p>@yield('page_subtitle','Kelola arsip surat dengan rapi dan mudah.')</p></div><div class="user-chip">👤 {{ session('admin_name','Admin') }}</div></header>
        @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert danger">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
