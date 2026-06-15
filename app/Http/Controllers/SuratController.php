<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SuratController extends Controller
{
    public function index(string $jenis)
    {
        $surats = Surat::where('jenis_surat', $jenis)->latest()->get();
        return view('surat.index', compact('surats', 'jenis'));
    }

    public function store(Request $request, string $jenis)
    {
        $data = $this->validateData($request);
        $data['jenis_surat'] = $jenis;
        $data['file_surat'] = $this->uploadFile($request);

        Surat::create($data);
        return redirect()->route('surat.index', $jenis)->with('success', 'Data surat berhasil ditambahkan.');
    }

    public function show(string $jenis, Surat $surat)
    {
        $this->checkJenis($jenis, $surat);
        return view('surat.show', compact('surat', 'jenis'));
    }

    public function edit(string $jenis, Surat $surat)
    {
        $this->checkJenis($jenis, $surat);
        return view('surat.edit', compact('surat', 'jenis'));
    }

    public function update(Request $request, string $jenis, Surat $surat)
    {
        $this->checkJenis($jenis, $surat);
        $data = $this->validateData($request, false);

        if ($request->hasFile('file_surat')) {
            $this->deleteFile($surat->file_surat);
            $data['file_surat'] = $this->uploadFile($request);
        }

        $surat->update($data);
        return redirect()->route('surat.index', $jenis)->with('success', 'Data surat berhasil diperbarui.');
    }

    public function print(string $jenis, Surat $surat)
    {
        $this->checkJenis($jenis, $surat);
        return view('surat.print', compact('surat', 'jenis'));
    }

    public function destroy(string $jenis, Surat $surat)
    {
        $this->checkJenis($jenis, $surat);
        $this->deleteFile($surat->file_surat);
        $surat->delete();
        return redirect()->route('surat.index', $jenis)->with('success', 'Data surat berhasil dihapus.');
    }

    private function validateData(Request $request, bool $fileRequired = true): array
    {
        return $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'tanggal_surat' => 'required|date',
            'asal_tujuan' => 'required|string|max:150',
            'perihal' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:1000',
            'file_surat' => ($fileRequired ? 'required' : 'nullable').'|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);
    }

    private function uploadFile(Request $request): ?string
    {
        if (!$request->hasFile('file_surat')) return null;
        $file = $request->file('file_surat');
        $namaFile = time().'_'.preg_replace('/[^A-Za-z0-9_.-]/', '_', $file->getClientOriginalName());
        $file->move(public_path('uploads/surat'), $namaFile);
        return $namaFile;
    }

    private function deleteFile(?string $file): void
    {
        if ($file && File::exists(public_path('uploads/surat/'.$file))) {
            File::delete(public_path('uploads/surat/'.$file));
        }
    }

    private function checkJenis(string $jenis, Surat $surat): void
    {
        abort_if($surat->jenis_surat !== $jenis, 404);
    }
}
