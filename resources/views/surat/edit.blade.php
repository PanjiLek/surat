@extends('layouts.app')
@section('title','Edit Surat - SIPS PRO')
@section('page_title','Edit Surat '.ucfirst($jenis))
@section('page_subtitle','Perbarui data surat yang sudah tersimpan.')
@section('content')
<div class="panel form-wide">
    <form method="POST" action="{{ route('surat.update',[$jenis,$surat->id]) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <label>Nomor Surat</label><input name="nomor_surat" value="{{ old('nomor_surat',$surat->nomor_surat) }}" required>
        <label>Tanggal Surat</label><input type="date" name="tanggal_surat" value="{{ old('tanggal_surat',$surat->tanggal_surat) }}" required>
        <label>{{ $jenis == 'masuk' ? 'Asal Surat' : 'Tujuan Surat' }}</label><input name="asal_tujuan" value="{{ old('asal_tujuan',$surat->asal_tujuan) }}" required>
        <label>Perihal</label><input name="perihal" value="{{ old('perihal',$surat->perihal) }}" required>
        <label>Keterangan</label><textarea name="keterangan" rows="4">{{ old('keterangan',$surat->keterangan) }}</textarea>
        <label>Ganti File Surat (opsional)</label><input type="file" name="file_surat" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
        <div class="form-actions"><a class="btn" href="{{ route('surat.index',$jenis) }}">Kembali</a><button class="btn primary">Update Data</button></div>
    </form>
</div>
@endsection
