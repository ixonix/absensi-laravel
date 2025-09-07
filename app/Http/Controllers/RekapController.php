<?php

namespace App\Http\Controllers;

use App\Guru;
use App\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    //

    public function index()
    {
        // $dtguru = DB::table('guru')->select('id', 'kodeguru', 'nama')->orderBy('kodeguru', 'asc')->get();
        $dtguru = Guru::distinct()->count(['nama']);
        // $ituguru = (int)$dtguru;
        // return $dtguru;

        $dtrekap = Riwayat::join('guru', 'guru.id', '=', 'riwayat.guru_id')
            // ->distinct()
            // ->where('guru_id', '=', $id)
            ->select(
                'riwayat.id',
                'guru.id',
                'guru.kodeguru',
                'guru.nama',
                'riwayat.tglabsen',
                'riwayat.jammasuk',
                'riwayat.jampulang',
                'riwayat.status_riwayat',
                'riwayat.status_pulang'
            )
            ->get();
        // return $dtrekap;
        return view('menu-admin-rekap.menu-rekap-tampil', compact('dtrekap', 'dtguru'));
    }

    public function lihatrekap()
    {
        // $lihatrekap = Guru::find($id);
        // // return $lihatrekap;
        // $datalihat = Riwayat::join('guru', 'guru.id', '=', 'riwayat.guru_id')
        //     ->where('guru_id', '=', $id)
        //     ->select(
        //         'riwayat.id',
        //         'guru.id',
        //         'guru.kodeguru',
        //         'guru.nama',
        //         'riwayat.tglabsen',
        //         'riwayat.jammasuk',
        //         'riwayat.jampulang',
        //         'riwayat.status_riwayat'
        //     )->limit(1)->get();
        // // return $dtlihat;
        return view('menu-admin-rekap.menu-rekap-lihat');
    }

    public function searchRekap(Request $request)
    {
        $fromDate   = $request->input('fromDate');
        $toDate     = $request->input('toDate');

        $dtrekap = Riwayat::join('guru', 'guru.id', '=', 'riwayat.guru_id')
            // ->where('guru_id', '=', $id)
            ->where('tglabsen', '>=', $fromDate)
            ->where('tglabsen', '<=', $toDate)
            ->select(
                'riwayat.id',
                'guru.id',
                'guru.kodeguru',
                'guru.nama',
                'riwayat.tglabsen',
                'riwayat.jammasuk',
                'riwayat.jampulang',
                'riwayat.status_riwayat',
                'riwayat.status_pulang'
            )->get();
        // dd($dtriwayat);
        return view('menu-admin-rekap.menu-rekap-tampil', compact('dtrekap'));
    }
}
