<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    //
    protected $table = 'absensi';
    protected $fillable = ['id', 'guru_id', 'tglmasuk', 'jammasuk', 'jampulang', 'status_absen'];
    // protected $dates = ['tglmasuk'];

    // Mengubah format tanggal
    protected $casts = [
        'tglmasuk' => 'datetime:Y-m-d',
        'jammasuk' => 'datetime:H:i:s',
        'jampulang' => 'datetime:H:i:s',
    ];
    // protected $dates = 'tglmasuk';

    // Relasi dengan table guru
    public function guru()
    {
        return $this->belongsTo('App\Guru', 'guru_id', 'id');
    }

    // Relasi dengan table Riwayat
    // public function riwayat()
    // {
    //     return $this->hasMany('App\Riwayat', 'absen_id', 'id');
    // }
}
