<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    //

    protected $table = 'guru';
    protected $fillable = ['id', 'kodeguru', 'nama', 'tempatlahir', 'tgllahir', 'email', 'alamat', 'nohp'];
    // Mengubah format tanggal
    protected $casts = ['tgllahir' => 'datetime:Y-m-d'];

    // Relasi dengan table absensi
    public function absensi()
    {
        return $this->hasMany('App\Absensi', 'guru_id', 'id');
    }

    // Relasi dengan table riwayat
    public function riwayat()
    {
        return $this->hasMany('App\Riwayat', 'guru_id', 'id');
    }

    // Relasi dengan table izin
    public function izin()
    {
        return $this->hasMany('App\Izin', 'guru_id', 'id');
    }
}
