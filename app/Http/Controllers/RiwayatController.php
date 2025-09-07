<?php

namespace App\Http\Controllers;

use App\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Menampilkan tampilan awal menu riwayat
        $dtriwayat = DB::table('riwayat')
            ->join('guru', 'guru.id', '=', 'riwayat.guru_id')
            ->where('riwayat.status_riwayat', '!=', null)
            ->select(
                'riwayat.id',
                'guru.kodeguru',
                'guru.nama',
                'riwayat.tglabsen',
                'riwayat.jammasuk',
                'riwayat.jampulang',
                'riwayat.status_riwayat',
                'riwayat.status_pulang',
                'riwayat.keterangan'
            )->orderBy('tglabsen', 'desc')
            ->get();
        return view('menu-admin-riwayat.menu-riwayat-tampil', compact('dtriwayat'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    // Membuka halaman untuk mencetak laporan
    public function bukacetaklaporan()
    {
        $agtguru = DB::table('guru')
            ->select('guru.id', 'guru.nama')
            ->get();
        return view('menu-admin-riwayat.menu-riwayat-cetaklaporan', compact('agtguru'));
    }

    // Mencari Laporan menurut tanggal awal dan akhir yang di inputkan Per Guru
    public function carilaporan($tglawal, $tglakhir, $nama_id)
    {
        $cetaklaporan = DB::table('riwayat')
            ->join('guru', 'guru.id', '=', 'riwayat.guru_id')
            // ->join('guru', 'guru.id', '=', 'izin.guru_id')
            ->whereBetween('tglabsen', [$tglawal, $tglakhir])
            // ->where('tglizin', [$tglawal])
            ->where('guru.id', [$nama_id])
            ->select(
                'riwayat.id',
                'guru.id',
                'guru.kodeguru',
                'guru.nama',
                'riwayat.tglabsen',
                'riwayat.jammasuk',
                'riwayat.jampulang',
                'riwayat.status_riwayat',
                'riwayat.status_pulang',
                'riwayat.keterangan'
            )->orderBy('tglabsen', 'asc')->get();

        $cariadmin = DB::table('users')->where('id', '!=', null)->first();
        return view('menu-admin-riwayat.menu-riwayat-cetak', compact('cetaklaporan', 'cariadmin'));
    }

    // Membuka tampilan cetak perbulan
    public function bukaperbulan()
    {
        return view('menu-admin-riwayat.menu-riwayat-cetakperbulan');
    }

    // Mencari Laporan Perbulan menurut tanggal 
    public function cariperbulan($tglawal, $tglakhir)
    {
        // $guruid = Guru::find($id);
        $cetakperbulan = DB::table('riwayat')
            ->join('guru', 'guru.id', '=', 'riwayat.guru_id')
            ->whereBetween('tglabsen', [$tglawal, $tglakhir])
            ->select(
                'riwayat.id',
                'riwayat.guru_id',
                'guru.id',
                'guru.kodeguru',
                'guru.nama',
                'riwayat.tglabsen',
                'riwayat.jammasuk',
                'riwayat.jampulang',
                'riwayat.status_riwayat',
                'riwayat.status_pulang',
                'riwayat.keterangan'
            )->orderBy('tglabsen', 'asc')->get();
        // $cetakperbulan = DB::table('riwayat')->distinct()->get(['guru_id']);
        // return $cetakperbulan;

        // $tanggal = DB::table('riwayat')->whereBetween('tglabsen', [$tglawal, $tglakhir])
        //     ->select('tglabsen')->get();

        $cariadmin = DB::table('users')->where('id', '!=', null)->first();
        return view('menu-admin-riwayat.menu-riwayat-cetaklapbulan', compact('cetakperbulan'));
    }

    // Filter data dengan tanggal
    public function search(Request $request)
    {
        $fromDate   = $request->input('fromDate');
        $toDate     = $request->input('toDate');

        $dtriwayat = DB::table('riwayat')
            ->join('guru', 'guru.id', '=', 'riwayat.guru_id')
            // ->where('riwayat.status_riwayat', '!=', null)
            ->where('tglabsen', '>=', $fromDate)
            ->where('tglabsen', '<=', $toDate)
            ->select(
                'riwayat.id',
                'guru.kodeguru',
                'guru.nama',
                'riwayat.tglabsen',
                'riwayat.jammasuk',
                'riwayat.jampulang',
                'riwayat.status_riwayat',
                'riwayat.status_pulang',
                'riwayat.keterangan'
            )->get();
        // dd($dtriwayat);
        return view('menu-admin-riwayat.menu-riwayat-tampil', compact('dtriwayat'));
    }
}
