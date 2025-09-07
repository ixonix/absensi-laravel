<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Guru;
use DateTime;
use DateTimeZone;
use App\Absensi;
use App\Rekap;
use App\Riwayat;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class ScanController extends Controller
{
    // Membuat Menu dengan array
    private $menu = [
        ['MASUK', 'absen-guru'],
        ['PULANG', 'absen-pulang']
    ];

    // Fungsi untuk tombol masuk pada menu array
    public function bukaabsenmasuk()
    {
        $hal = 'MASUK';
        $listmenu = $this->menu;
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
        return view('scan-absensi.scan-masuk', compact('listmenu', 'hal', 'dtabsensi'));
    }

    // Fungsi untuk tombol pulang pada menu array
    public function bukaabsenpulang()
    {
        $hal = 'PULANG';
        $listmenu = $this->menu;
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
        return view('scan-absensi.scan-pulang', compact('listmenu', 'hal', 'dtabsensi'));
    }


    // Fungsi saat guru memasukkan QR Code di absen masuk
    public function absenmasuk(Request $request)
    {
        DB::beginTransaction();
        // $data = $request->all();
        // return $data;

        // Menentukan zona waktu dari jam 
        $timezone = 'Asia/Jakarta';
        $date = new DateTime('now', new DateTimeZone($timezone));
        // $date = Carbon::createFromTimeString('now', 'Asia/Jakarta');

        // Ini untuk Menentukan jam masuk dan isoformat untuk menformat jam tersebut menjadi agar spesifik untuk pagi hari
        $telat = Carbon::parse('07:00:00');
        $telatmasuk = $telat->isoFormat('HH:mm:ss a');
        // return $telatmasuk;
        $tanggal = $date->format('Y-m-d');
        $localtime = $date->format('H:i:s');

        try {
            foreach ($request->idguru as $guru) {
                # code...
                // Mengkodisikan jika guru telat masuk atau tepat waktu saat absen masuk
                if ($localtime <= $telatmasuk) {
                    $idabsensi = Absensi::create([
                        'guru_id' => $guru,
                        'tglmasuk' => $tanggal,
                        'jammasuk' => $localtime,
                        'status_absen' => 'Masuk'
                    ]);

                    Riwayat::create([
                        'guru_id' => $guru,
                        // 'absen_id' => $idterakhir,
                        'tglabsen' => $tanggal,
                        'jammasuk' => $localtime,
                        'status_riwayat' => 'Masuk-Tepat',
                        'status_pulang' => 'BelumPulang'
                    ]);
                } else {
                    $idabsensi2 = Absensi::create([
                        'guru_id' => $guru,
                        'tglmasuk' => $tanggal,
                        'jammasuk' => $localtime,
                        'status_absen' => 'Telat'
                    ]);

                    // $idterakhir2 = $idabsensi2->id;

                    Riwayat::create([
                        'guru_id' => $guru,
                        // 'absen_id' => $idterakhir2,
                        'tglabsen' => $tanggal,
                        'jammasuk' => $localtime,
                        'status_riwayat' => 'Masuk-Telat',
                        'status_pulang' => 'BelumPulang'
                    ]);
                }
            }
        } catch (Exception $ex) {
            DB::rollback();
            return redirect('absen-guru')->with('pesanslh', 'Anda Gagal Absen Masuk');
        }
        DB::commit();
        return redirect('absen-guru')->with('pesan', 'Anda Berhasil Absen Masuk');
    }


    // Fungsi saat guru memasukkan QR Code di absen pulang
    public function absenpulang(Request $request)
    {

        DB::beginTransaction();
        $data = $request->all();
        // return $data;

        $timezone = 'Asia/Jakarta';
        $date = new DateTime('now', new DateTimeZone($timezone));
        $localtimepulang = $date->format('H:i:s');
        $guru = $request->idguru;
        try {
            # code...
            Guru::findOrfail($guru);
            Riwayat::where('guru_id', '=', $guru)->update([
                'jampulang' => $localtimepulang,
                'status_pulang' => 'Pulang'
                // 'status_riwayat' => 'Selesai'
            ]);
            Absensi::where('guru_id', '=', $guru)->delete();
        } catch (Exception $ex) {
            DB::rollback();
            return redirect('absen-pulang')->with('pesanslh', 'Anda Gagal Absen Pulang');
        }

        DB::commit();
        return redirect('absen-pulang')->with('pesan', 'Anda Berhasil Absen Pulang');
    }


    // Mencari data Guru menurut QR COde yang di scan
    public function cari($kode = null)
    {
        $dtabsen = Guru::where('kodeguru', '=', $kode)
            ->select('id', 'nama', 'kodeguru', 'email', 'alamat', 'nohp')
            ->get();
        $jmldata = $dtabsen->count();
        if ($jmldata > 0) {
            return $dtabsen;
        } else {
            $hsl = collect([
                ['id' => '', 'nama' => '', 'kodeguru' => '', 'email' => '', 'alamat' => '', 'nohp' => '']
            ]);
            return $hsl;
        }

        return $dtabsen;
    }
}
