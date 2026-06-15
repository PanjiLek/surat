@extends('layouts.app')
@section('title','Dashboard - SIPS PRO')
@section('page_title','Dashboard')
@section('page_subtitle','Ringkasan data pengarsipan surat masuk dan surat keluar.')
@section('content')
<div class="cards">
    <div class="card stat purple"><span>Surat Masuk</span><strong>{{ $totalMasuk }}</strong><p>Total arsip surat masuk</p></div>
    <div class="card stat blue"><span>Surat Keluar</span><strong>{{ $totalKeluar }}</strong><p>Total arsip surat keluar</p></div>
    <div class="card stat green"><span>Total Surat</span><strong>{{ $totalSurat }}</strong><p>Semua arsip tersimpan</p></div>
</div>
<div class="panel">
    <div class="panel-head"><h3>Surat Terbaru</h3><a class="btn primary" href="{{ route('surat.index','masuk') }}">Tambah Surat</a></div>
    <table>
        <thead><tr><th>No</th><th>Jenis</th><th>Nomor</th><th>Perihal</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($suratTerbaru as $s)
            <tr>
                <td>{{ $loop->iteration }}</td><td><span class="badge {{ $s->jenis_surat }}">{{ ucfirst($s->jenis_surat) }}</span></td><td>{{ $s->nomor_surat }}</td><td>{{ $s->perihal }}</td><td>{{ date('d/m/Y', strtotime($s->tanggal_surat)) }}</td><td><a class="btn small" href="{{ route('surat.show',[$s->jenis_surat,$s->id]) }}">Lihat</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">Belum ada data surat.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
