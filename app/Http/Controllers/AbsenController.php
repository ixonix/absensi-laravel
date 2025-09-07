<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DateTime;
use DateTimeZone;
use App\Absensi;
use App\Guru;
use App\Riwayat;
use Exception;

class AbsenController extends Controller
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
        // Menampilkan Tampilan Awal Menu Absen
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


        return view('menu-admin-absen.menu-absen-tampil', compact('dtabsensi'));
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
        // Membuka menu absen pulang
        $dtabsensi = Absensi::findOrfail($id);
        return view('menu-admin-absen.menu-absen-pulang', compact('dtabsensi'));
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
        DB::beginTransaction();
        $data = $request->all();
        // return $data;
        $timezone = 'Asia/Jakarta';
        $date = new DateTime('now', new DateTimeZone($timezone));
        $localtimepulang = $date->format('H:i:s');
        // $guru = $request->idguru;
        // $absensi = Absensi::find('id');
        // $riwayat = Absensi::find('id');
        // return $Absen;
        try {
            # code...
            // Guru::findOrfail($guru);
            // Riwayat::where('guru_id', '=', $guru)->update([
            //     'jampulang' => $localtimepulang,
            //     // 'status_riwayat' => 'Selesai'
            // ]);
            // Absensi::where('guru_id', '=', $guru)->delete();


            $Absen = Absensi::findOrfail($id);
            $Absen = Riwayat::where('id', '=', $id)->update([
                'jampulang' => $localtimepulang,
                'status_pulang' => 'PulangAwal',
                'keterangan' => $request->keterangan
            ]);
            $Absen = Absensi::where('id', '=', $id)->delete();
        } catch (Exception $ex) {
            DB::rollback();
            return redirect('home')->with('pesanslh', 'Anda Gagal Absen Pulang Awal');
        }

        DB::commit();
        return redirect('home')->with('pesan', 'Anda Berhasil Absen Pulang Awal');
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
}
