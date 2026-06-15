<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    protected $fillable = [
        'jenis_surat', 'nomor_surat', 'tanggal_surat', 'asal_tujuan',
        'perihal', 'keterangan', 'file_surat'
    ];
}
