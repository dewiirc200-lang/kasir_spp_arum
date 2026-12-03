<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kelas;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_siswa',
        'nis',
        'jurusan',
        'kelas_id',
        'email',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class,'kelas_id');   
    }
}
