<?php

namespace App\Http\Controllers;

use App\Absensi;
use App\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    // Menampilkan data absensi pada menu dashboard
    public function index()
    {
        $dtabsensi = DB::table('absensi')
            ->join('guru', 'guru.id', '=', 'absensi.guru_id')
            ->where('absensi.status_absen', '=', 'Masuk')
            ->orWhere('absensi.status_absen', '=', 'Telat')
            ->select(
                'absensi.id',
                'guru.nama',
                'absensi.tglmasuk',
                'absensi.jammasuk',
                'absensi.jampulang',
                'absensi.status_absen'
            )->get();
        $hitungguru = Guru::count();
        $absenhariini = Absensi::count();
        return view('menu-admin-dashboard.menu-dashboard', compact('dtabsensi', 'hitungguru', 'absenhariini'));
    }
}
