<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Exception;
use App\Izin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IzinController extends Controller
{
    //
    public function index()
    {
        // Membuka menu izin tampil
        $dtizin = DB::table('izin')
            ->join('guru', 'guru.id', '=', 'izin.guru_id')
            ->where('izin.keterangan', '!=', null)
            ->select(
                'izin.id',
                'guru.kodeguru',
                'guru.nama',
                'izin.tglizin',
                'izin.tglkembali',
                'izin.keterangan'
            )->orderBy('tglizin', 'desc')->get();
        return view('menu-admin-izin.menu-izin-tampil', compact('dtizin'));
    }

    // Fungsi untuk membuka menu tambah data izin guru
    public function add()
    {
        $tglizin = Carbon::now();
        $tglkembali = Carbon::now();
        // $tglhrskembali = $tglskg->addDays(7)->format('Y-m-d');

        $agtguru = DB::table('guru')
            ->select('guru.id', 'guru.nama')
            ->get();
        // return $agtguru;
        return view('menu-admin-izin.menu-izin-add', compact('tglizin', 'tglkembali', 'agtguru'));
    }

    // Fungsi untuk menyimpan data izin yang dibuat
    public function simpan(Request $request)
    {

        DB::beginTransaction();

        // $data = $request->all();

        try {
            //code...

            // $simpan = Izin::create([
            $simpan = new Izin;
            $simpan->guru_id    = $request->nama_id;
            $simpan->tglizin    = $request->tglizin;
            $simpan->tglkembali = $request->tglkembali;
            $simpan->keterangan = $request->keterangan;
            $simpan->save();
            // ]);
        } catch (Exception $ex) {
            //throw $th;
            DB::rollback();
            return redirect('izin')->with('pesanslh', 'Anda Gagal Menambahkan Izin Guru');
        }
        // Jika berhasil menambahkan data guru
        DB::commit();
        return redirect('izin')->with('pesan', 'Anda Berhasil Menambah Izin Guru');
    }

    // public function cetaksurat()
    // {
    //     return view('menu-admin-izin.menu-izin-cetaksurat');
    // }

    // Fungsi untuk mencari laporan Izin guru
    public function carilaporan($tglawal, $tglakhir)
    {
        $cetaklaporan = DB::table('izin')
            ->join('guru', 'guru.id', '=', 'izin.guru_id')
            ->whereBetween('tglizin', [$tglawal, $tglakhir])
            // ->where('guru.id', [$nama_id])
            ->select(
                'izin.id',
                'guru.kodeguru',
                'guru.nama',
                'izin.tglizin',
                'izin.tglkembali',
                'izin.keterangan'
            )->get();
        $cariadmin = DB::table('users')->where('id', '!=', null)->get();
        return view('menu-admin-izin.menu-izin-laporan', compact('cetaklaporan', 'cariadmin'));
    }

    // Fungsi untuk membuka cetak laporan
    public function bukacetaklaporan()
    {
        $agtguru = DB::table('guru')
            ->select('guru.id', 'guru.nama')
            ->get();
        return view('menu-admin-izin.menu-izin-cetaklapor', compact('agtguru'));
    }

    // Fungsi untuk men filter data dengan menggunakan tanggal yang di inputkan
    public function search(Request $request)
    {
        $fromDate   = $request->input('fromDate');
        $toDate     = $request->input('toDate');

        $dtizin = DB::table('izin')
            ->join('guru', 'guru.id', '=', 'izin.guru_id')
            // ->where('izin.keterangan', '!=', null)
            ->where('tglizin', '>=', $fromDate)
            ->where('tglizin', '<=', $toDate)
            ->select(
                'izin.id',
                'guru.kodeguru',
                'guru.nama',
                'izin.tglizin',
                'izin.tglkembali',
                'izin.keterangan'
            )->get();
        // dd($dtriwayat);
        return view('menu-admin-izin.menu-izin-tampil', compact('dtizin'));
    }
}
