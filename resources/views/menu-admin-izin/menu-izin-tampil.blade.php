@extends('layouts.app-dashboard')
@section('izin', 'active')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style=" border-radius: 20px;   background-color: rgb(207, 207, 207)"">
                                    <div class="    card-header">
                    {{-- <h5>Dashboard</h5> --}}
                </div>
                <div class="card-body">
                    <h3 class="text-center font-weight-bold">
                        IZIN GURU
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
                    <div class="card-header">
                        <div class="col-md-6">
                            <a style="background-color: rgb(255, 38, 0);margin-left: 50%"
                                class="btn btn-primary font-weight-bold btn-round  btn-block mb-1"
                                href="{{ url('izinadd') }}">
                                TAMBAH IZIN
                            </a>
                            <a style="background-color: rgb(253, 81, 51);margin-left: 50%"
                                class="btn btn-primary font-weight-bold btn-round  btn-block mb-1"
                                href="{{ url('izinlaporan') }}">
                                CETAK LAPORAN
                            </a>
                        </div>
                        <div class="card-body table-responsive">
                            <form action="{{ url('search-izin') }}" method="POST">
                                @csrf
                                <br>

                                <div class="row">
                                    <div class="col-md-5 ml-5 pr-1">
                                        <div class="form-group">
                                            <span for="date" class="font-weight-bold text-center"> Tanggal Izin Awal</span>
                                            <input style="background-color: rgb(248, 150, 133)" type="date"
                                                class="form-control" id="fromDate" name="fromDate" required>
                                        </div>
                                    </div>

                                    <div class="col-md-5 ml-2 pr-1">
                                        <div class="form-group">
                                            <span for="date" class="font-weight-bold"> Tanggal Izin Akhir</span>
                                            <input style="background-color: rgb(248, 176, 164); " type="date"
                                                class="form-control" id="toDate" name="toDate" required>
                                        </div>
                                    </div>

                                    <div class="ml-5 font-weight-bold active text-right">
                                        <div class="form-group">
                                            <button type="submit" style=" background: green;"
                                                class="btn font-weight-bold btn-round btn-lg " name="search"
                                                title="Search">Cari</button>
                                        </div>
                                    </div>
                                </div>


                                {{-- <h6 for="date" class="col-form-label col-sm-2 font-weight-normal">Tanggal Izin
                                                Awal</h6>
                                            <div class="col-sm-3">
                                                <input type="date" class="form-control input-sm" id="fromDate"
                                                    name="fromDate" required>
                                            </div> --}}
                                {{-- <h6 for="date" class="col-form-label col-sm-2 font-weight-normal">Tanggal Izin
                                                Akhir</h6>
                                            <div class="col-sm-3">
                                                <input type="date" class="form-control input-sm" id="toDate" name="toDate"
                                                    required>
                                            </div> --}}
                                <br>
                            </form>
                        </div>

                        <div class="card-body">
                            <div class="toolbar">
                                <!--        Here you can write extra buttons/actions for the toolbar              -->
                            </div>
                            <table id="table" class="table table-striped table-bordered" style="width:100%">
                                <thead class=" text-primary text-sm-center">
                                    <tr style="font-size: 14px">
                                        <th class="text-center font-weight-bold">No</th>
                                        <th class="text-center font-weight-bold">Nama Guru</th>
                                        <th class="text-center font-weight-bold">Tanggal Izin</th>
                                        <th class="text-center font-weight-bold">Tanggal Kembali</th>
                                        <th class="text-center font-weight-bold">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $no = 1;
                                    @endphp
                                    @foreach ($dtizin as $item)
                                        <tr>
                                            <td class="text-center font-weight-bold">@php
                                                echo $no++;
                                            @endphp</td>
                                            <td class="text-center font-weight-bold">{{ $item->nama }}</td>
                                            <td class="text-center font-weight-bold">
                                                {{ date('d - F - Y', strtotime($item->tglizin)) }}</td>
                                            <td class="text-center font-weight-bold">
                                                {{ date('d - F - Y', strtotime($item->tglkembali)) }}</td>
                                            <td class="text-center font-weight-bold">{{ $item->keterangan }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                {{-- <tfoot>
                                    <tr>
                                        <th class="text-center font-weight-bold">No</th>
                                        <th class="text-center font-weight-bold">Nama Guru</th>
                                        <th class="text-center font-weight-bold">Tanggal Izin</th>
                                        <th class="text-center font-weight-bold">Tanggal Kembali</th>
                                        <th class="text-center font-weight-bold">Keterangan</th>
                                    </tr>
                                </tfoot> --}}
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <script src="{{ asset('assets-dashboard/js/core/jquery.min.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/core/popper.min.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/core/bootstrap.min.js') }}"></script>
    @endsection
    @section('script')
        <script>
            $('#table').DataTable();
        </script>

    @endsection
