<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    //
    protected $table = 'izin';
    protected $fillable = ['guru_id', 'tglizin', 'tglkembali', 'keterangan'];
    // protected $dates = ['tglizin', 'tglkembali'];
    protected $casts = [
        'tglizin' => 'datetime:Y-m-d',
        'tglkembali' => 'datetime:Y-m-d'
    ];

    // Relasi dengan table guru
    public function guru()
    {
        return $this->belongsTo('App\Guru', 'guru_id', 'id');
    }
}
