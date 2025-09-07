<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Guru;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Validator;

class GuruController extends Controller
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
        // Menampilkan tampilan awal menu guru
        $dtguru = Guru::all();
        return view('menu-admin-guru.menu-guru-tampil', compact('dtguru'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Menampilkan tanggal hari ini
        $tgllahir = Carbon::now();
        // Menampilkan halaman tambah guru
        return view('menu-admin-guru.menu-guru-tambahguru', compact('tgllahir'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    // Fungsi untuk menyimpan data guru
    public function store(Request $request)
    {
        // Menambahkan Data Guru
        DB::beginTransaction();

        $data = $request->all();

        // Validator untuk mengisi data
        $validator = Validator::make($data, [
            'kodeguru'      =>  'required|unique:guru,kodeguru',
            'nama'          =>  'required',
            'tempatlahir'   =>  'required',
            'tgllahir'      =>  'required',
            'email'         =>  'required',
            'alamat'        =>  'required',
            'nohp'          =>  'required'
        ]);

        // Jika terjadi kesalahan saat validasi
        if ($validator->fails()) {
            # code...
            return redirect()->back()->withErrors($validator)->withInput($data);
        }

        try {

            // Menambahkan Data Guru ke dalam database
            $addguru = new Guru;
            $addguru->kodeguru = $request->kodeguru;
            $addguru->nama = $request->nama;
            $addguru->tempatlahir = $request->tempatlahir;
            $addguru->tgllahir = $request->tgllahir;
            $addguru->email = $request->email;
            $addguru->alamat = $request->alamat;
            $addguru->nohp = $request->nohp;
            $addguru->save();
        } catch (Exception $ex) {
            // jika gagal menambahkan data guru
            DB::rollback();
            return redirect('guru')->with('pesanslh', 'Anda Gagal Menambahkan Data Guru');
        }
        // Jika berhasil menambahkan data guru
        DB::commit();
        return redirect('guru')->with('pesan', 'Anda Berhasil Menambah Data Guru');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Menampilkan ID Card dari guru yang ada
        $cetakguru = Guru::find($id);

        return view('menu-admin-guru.menu-guru-cetakqr', compact('cetakguru'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // Mencari ID Guru
        $editguru = Guru::findOrfail($id);
        return view('menu-admin-guru.menu-guru-edit', compact('editguru'));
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

        // Validator untuk mengisi data
        $validator = Validator::make($data, [
            'kodeguru'      =>  'required|unique:guru,kodeguru,' . $id,
            'nama'          =>  'required',
            'tempatlahir'   =>  'required',
            'tgllahir'      =>  'required',
            'email'         =>  'required',
            'alamat'        =>  'required',
            'nohp'          =>  'required'
        ]);

        // Jika terjadi kesalahan saat validasi
        if ($validator->fails()) {
            # code...
            return redirect()->back()->withErrors($validator)->withInput($data);
        }

        try {

            // Mengupdate Data Guru ke dalam database
            $addguru = Guru::findOrfail($id);
            $addguru->kodeguru = $request->kodeguru;
            $addguru->nama = $request->nama;
            $addguru->tempatlahir = $request->tempatlahir;
            $addguru->tgllahir = $request->tgllahir;
            $addguru->email = $request->email;
            $addguru->alamat = $request->alamat;
            $addguru->nohp = $request->nohp;
            $addguru->update();
        } catch (Exception $ex) {
            // jika gagal menambahkan data guru
            DB::rollback();
            return redirect('guru')->with('pesanslh', 'Anda Gagal Mengupdate Data Guru');
        }
        // Jika berhasil menambahkan data guru
        DB::commit();
        return redirect('guru')->with('pesan', 'Anda Berhasil Mengupdate Data Guru');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    // Menampilkan Menu Hapus Guru
    public function hapus($id)
    {
        // $id = $request->id;
        $hapusguru = Guru::find($id);
        return view('menu-admin-guru.menu-guru-hapus', compact('hapusguru'));
    }

    // Fungsi untuk menghapus Data Guru
    public function destroy($id)
    {
        // Menghapus Data Guru
        DB::beginTransaction();

        try {
            $hapus = Guru::findOrfail($id);
            $hapus->delete();
        } catch (Exception $ex) {
            //throw $th;
            DB::rollback();
            return redirect('guru')->with('pesanslh', 'Hapus Data Guru Gagal');
        }
        DB::commit(); // Mengunci simpan data ke dalam tabel
        return redirect('guru')->with('pesan', 'Hapus Data Guru Berhasil');
    }

    // Mencetak semua kartu dari data guru yang ada
    public function semuakartu()
    {
        $dtguru = Guru::all();
        return view('menu-admin-guru.menu-guru-cetaksemua', compact('dtguru'));
    }
}
