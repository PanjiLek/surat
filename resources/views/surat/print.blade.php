<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Cetak Surat</title><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>
<body class="print-page">
<div class="print-box">
    <div class="kop"><h2>SIPS PRO</h2><p>Sistem Informasi Pengarsipan Surat</p><hr></div>
    <h3>LEMBAR DATA SURAT {{ strtoupper($jenis) }}</h3>
    <table class="print-table"><tr><th>Nomor Surat</th><td>{{ $surat->nomor_surat }}</td></tr><tr><th>Tanggal Surat</th><td>{{ date('d/m/Y', strtotime($surat->tanggal_surat)) }}</td></tr><tr><th>{{ $jenis=='masuk'?'Asal Surat':'Tujuan Surat' }}</th><td>{{ $surat->asal_tujuan }}</td></tr><tr><th>Perihal</th><td>{{ $surat->perihal }}</td></tr><tr><th>Keterangan</th><td>{{ $surat->keterangan ?: '-' }}</td></tr></table>
    <div class="ttd"><p>Admin Arsip</p><br><br><b>{{ session('admin_name','Administrator') }}</b></div>
</div>
<script>window.print()</script>
</body></html>
