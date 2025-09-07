<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    //
    protected $table = 'riwayat';
    protected $fillable = ['guru_id', 'tglabsen', 'jammasuk', 'jampulang', 'status_riwayat', 'status_pulang', 'keterangan'];
    // protected $dates = ['tglabsen'];

    // Mengubah format tanggal
    protected $casts = [
        'tglabsen' => 'datetime:Y-m-d',
        'jammasuk' => 'datetime:H:i:s',
        'jampulang' => 'datetime:H:i:s',
    ];

    // Relasi dengan table guru
    public function guru()
    {
        return $this->belongsTo('App\Guru', 'guru_id', 'id');
    }
    // Relasi dengan table absen
    // public function absensi()
    // {
    //     return $this->belongsTo('App\Absensi', 'absen_id', 'id');
    // }
}
