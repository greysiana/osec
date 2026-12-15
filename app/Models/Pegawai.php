<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';
    protected $fillable = [
        'nama',
        'foto',
        'jenis_kelamin',
        'tempat_lahir',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'kelurahan',
        'alamat',
        'kode_pos',
        'pendidikan_terakhir',
        'jurusan',
        'email',
        'no_hp',
        'tanggal_lahir',
        'id_jabatan',
        'kode_pegawai',
        'status_kepegawaian',
        'status',
        'tanggal_masuk',
        'username',
        'password'
    ];
    protected $hidden = [
        'password'
    ];
    public function jabatan()
    {
        return $this->belongsTo(
            Jabatan::class,
            'id_jabatan',
            'id_jabatan'
        );
    }
}
