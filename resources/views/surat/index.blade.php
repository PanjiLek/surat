@extends('layouts.app')
@section('title', 'Surat '.ucfirst($jenis).' - SIPS PRO')
@section('page_title', 'Surat '.ucfirst($jenis))
@section('page_subtitle', $jenis == 'masuk' ? 'Kelola data surat masuk dan file arsipnya.' : 'Kelola data surat keluar dan file arsipnya.')
@section('content')
<div class="grid-two">
    <div class="panel form-panel">
        <h3>Tambah Surat {{ ucfirst($jenis) }}</h3>
        <form method="POST" action="{{ route('surat.store',$jenis) }}" enctype="multipart/form-data">
            @csrf
            <label>Nomor Surat</label><input name="nomor_surat" required placeholder="Contoh: 001/SP/VI/2026">
            <label>Tanggal Surat</label><input type="date" name="tanggal_surat" required>
            <label>{{ $jenis == 'masuk' ? 'Asal Surat' : 'Tujuan Surat' }}</label><input name="asal_tujuan" required placeholder="Nama instansi/orang">
            <label>Perihal</label><input name="perihal" required placeholder="Perihal surat">
            <label>Keterangan</label><textarea name="keterangan" rows="3" placeholder="Catatan tambahan"></textarea>
            <label>Upload File Surat</label><input type="file" name="file_surat" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
            <button class="btn primary full">Simpan Surat</button>
        </form>
    </div>
    <div class="panel">
        <div class="panel-head"><h3>Daftar Surat {{ ucfirst($jenis) }}</h3><span class="count">{{ $surats->count() }} data</span></div>
        <table>
            <thead><tr><th>No</th><th>Nomor</th><th>Perihal</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($surats as $s)
                <tr>
                    <td>{{ $loop->iteration }}</td><td>{{ $s->nomor_surat }}</td><td>{{ $s->perihal }}</td><td>{{ date('d/m/Y', strtotime($s->tanggal_surat)) }}</td>
                    <td class="actions"><a class="btn small" href="{{ route('surat.show',[$jenis,$s->id]) }}">Lihat</a><a class="btn small warning" href="{{ route('surat.edit',[$jenis,$s->id]) }}">Edit</a><a class="btn small success" href="{{ route('surat.print',[$jenis,$s->id]) }}" target="_blank">Print</a><form method="POST" action="{{ route('surat.destroy',[$jenis,$s->id]) }}" onsubmit="return confirm('Hapus surat ini?')">@csrf @method('DELETE')<button class="btn small danger">Hapus</button></form></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Belum ada data surat {{ $jenis }}.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
