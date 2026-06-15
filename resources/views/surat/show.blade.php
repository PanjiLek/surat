@extends('layouts.app')
@section('title','Detail Surat - SIPS PRO')
@section('page_title','Detail Surat '.ucfirst($jenis))
@section('page_subtitle','Informasi lengkap dan preview file surat.')
@section('content')
<div class="panel detail">
    <div class="detail-head"><h3>{{ $surat->perihal }}</h3><span class="badge {{ $jenis }}">Surat {{ ucfirst($jenis) }}</span></div>
    <div class="info-grid"><div><small>Nomor Surat</small><b>{{ $surat->nomor_surat }}</b></div><div><small>Tanggal</small><b>{{ date('d/m/Y', strtotime($surat->tanggal_surat)) }}</b></div><div><small>{{ $jenis=='masuk'?'Asal':'Tujuan' }}</small><b>{{ $surat->asal_tujuan }}</b></div><div><small>Keterangan</small><b>{{ $surat->keterangan ?: '-' }}</b></div></div>
    <div class="form-actions"><a class="btn" href="{{ route('surat.index',$jenis) }}">Kembali</a><a class="btn warning" href="{{ route('surat.edit',[$jenis,$surat->id]) }}">Edit</a><a class="btn success" target="_blank" href="{{ route('surat.print',[$jenis,$surat->id]) }}">Cetak</a>@if($surat->file_surat)<a class="btn primary" target="_blank" href="{{ asset('uploads/surat/'.$surat->file_surat) }}">Buka File</a>@endif</div>
</div>
@if($surat->file_surat)
<div class="panel preview"><h3>Preview File</h3>@php $ext = strtolower(pathinfo($surat->file_surat, PATHINFO_EXTENSION)); @endphp @if($ext == 'pdf')<iframe src="{{ asset('uploads/surat/'.$surat->file_surat) }}"></iframe>@elseif(in_array($ext,['jpg','jpeg','png']))<img src="{{ asset('uploads/surat/'.$surat->file_surat) }}" alt="File Surat">@else<p>File dokumen tidak bisa dipreview langsung. Klik tombol Buka File untuk mengunduh/membuka.</p>@endif</div>
@endif
@endsection
