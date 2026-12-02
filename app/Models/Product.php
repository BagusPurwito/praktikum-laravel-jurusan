<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiKriteria extends Model
{
    protected $table = 'nilai_kriteria';

    protected $fillable = [
        'nama_pegawai',
        'kinerja',
        'kedisiplinan',
        'kepribadian',
        'kreativitas',
        'keaktifan',
        'kepedulian'
    ];
}
