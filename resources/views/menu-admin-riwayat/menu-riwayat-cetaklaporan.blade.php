@extends('layouts.app-dashboard')
@section('riwayat', 'active')

@section('content')

    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style=" border-radius: 20px;   background-color: rgb(207, 207, 207)">
                    <div class="card-header">
                        {{-- <h5>Dashboard</h5> --}}
                    </div>
                    <div class="card-body">
                        <h3 class="text-center font-weight-bold">
                            CETAK LAPORAN ABSEN
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div style="border-radius: 40px; background-color: rgb(207, 207, 207)" class="card active">
                    <div class="card-body">
                        {{-- <div class="input-group mb-3">
                            <label for="label">Tanggal Awal</label>
                            <input type="date" name="tglawal" id="tglawal" class="form-control ml-5">
                        </div>
                        <div class="input-group mb-3">
                            <label for="label">Tanggal Akhir</label>
                            <input type="date" name="tglakhir" id="tglakhir" class="form-control ml-5">
                        </div>
                        <div class="input-group mb-3">
                            <a onclick="this.href='cetak/'+document.getElementById('tglawal').value + '/' + document.getElementById('tglakhir').value"
                                class="btn btn-primary text-white">Cetak Laporan</a>
                        </div> --}}

                        <div class="row">
                            <div class="col-md-5 ml-5 pr-1">
                                <div class="form-group">
                                    <span for="date" class="font-weight-bold font-weight-bold text-center"> Tanggal
                                        Awal</span>
                                    <input style="background-color: rgb(248, 150, 133)" type="date" class="form-control"
                                        id="tglawal" name="tglawal" required>
                                </div>
                            </div>

                            <div class="col-md-5 ml-2 pr-1">
                                <div class="form-group">
                                    <span for="date" class="font-weight-bold font-weight-bold"> Tanggal Akhir</span>
                                    <input style="background-color: rgb(248, 176, 164); " type="date" class="form-control"
                                        id="tglakhir" name="tglakhir" required>
                                </div>
                            </div>
                            <div class="col-md-5 ml-5 pr-1">
                                <div class="form-group">
                                    <span for="nama_id" class="font-weight-bold font-weight-bold">Nama Guru : </span>
                                    {{-- <div class="col-sm-10"> --}}
                                    {{-- <div class="form-group"> --}}
                                    <select class="custom-select custom-select-sm" name="nama_id" id="nama_id"
                                        style="border-radius: 25px;background-color: rgb(248, 176, 164);" required>
                                        <option class="font-weight-bold" selected disabled value="">- Pilih Guru
                                            -
                                        </option>
                                        @foreach ($agtguru as $agt)
                                            <option class="font-weight-bold" value="{{ $agt->id }}">
                                                {{ $agt->nama }}</option>
                                        @endforeach
                                    </select>
                                    {{-- </div> --}}
                                    {{-- </div> --}}
                                </div>
                            </div>

                        </div>

                        <div class="text-right">
                            <div class="ml-5 mt-2 font-weight-bold active text-right">
                                <div class="form-group">

                                    <a style=" background: rgb(255, 255, 255); "
                                        onclick="this.href='cetak/'+document.getElementById('tglawal').value + '/' + document.getElementById('tglakhir').value + '/' + document.getElementById('nama_id').value"
                                        class="btn font-weight-bold btn-round btn-mn ">Cetak Laporan</a>
                                    <a href="{{ url('riwayat') }}"
                                        class="btn bg-danger font-weight-bold btn-round btn-lg ">BACK</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <script src="{{ asset('assets-dashboard/js/core/jquery.min.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/core/popper.min.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/core/bootstrap.min.js') }}"></script>

    @endsection
