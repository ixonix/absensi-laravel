@extends('layouts.app-dashboard')
@section('riwayat', 'active')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style=" border-radius: 20px;   background-color: rgb(207, 207, 207)"">
                                                <div class="         card-header">
                    {{-- <h5>Dashboard</h5> --}}
                </div>
                <div class="card-body">
                    <h3 class="text-center font-weight-bold">
                        LAPORAN
                    </h3>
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
                                href="{{ url('laporan') }}">
                                CETAK LAPORAN PER GURU
                            </a>
                            <a style="background-color: rgb(255, 38, 0);margin-left: 50%"
                                class="btn btn-primary font-weight-bold btn-round  btn-block mb-1"
                                href="{{ url('laporanperbulan') }}">
                                CETAK LAPORAN PERBULAN
                            </a>
                        </div>

                        <form action="{{ url('search-riwayat') }}" method="POST">
                            @csrf
                            <br>
                            <div class="row">
                                <div class="col-md-5 ml-5 pr-1">
                                    <div class="form-group">
                                        <span for="date" class="font-weight-bold text-center"> Tanggal Absen Awal</span>
                                        <input style="background-color: rgb(248, 150, 133)" type="date"
                                            class="form-control" id="fromDate" name="fromDate" required>
                                    </div>
                                </div>

                                <div class="col-md-5 ml-2 pr-1">
                                    <div class="form-group">
                                        <span for="date" class="font-weight-bold"> Tanggal Absen Akhir</span>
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
                                <br>
                        </form>
                    </div>

                    <div class="card-body">

                        <div class="toolbar">
                            <!--        Here you can write extra buttons/actions for the toolbar              -->
                        </div>
                        <table id="table" class="table table-striped table-bordered" style="width:100%">
                            <thead class="text-primary text-sm-center">
                                <tr style="font-size: 14px">
                                    <th class="text-center font-weight-bold">No</th>
                                    <th class="text-center font-weight-bold">Kode Guru</th>
                                    <th class="text-center font-weight-bold">Nama Guru</th>
                                    <th class="text-center font-weight-bold">Tanggal Absen</th>
                                    <th class="text-center font-weight-bold">Jam Masuk</th>
                                    <th class="text-center font-weight-bold">Jam Pulang</th>
                                    <th class="text-center font-weight-bold">Status</th>
                                    <th class="text-center font-weight-bold">Status Pulang</th>
                                    <th class="text-center font-weight-bold">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($dtriwayat as $item)
                                    <tr class="text-center font-weight-bold">
                                        <td>@php
                                            echo $no++;
                                        @endphp</td>
                                        <td>{{ $item->kodeguru }}</td>
                                        <td class="text-left">
                                            {{ $item->nama }}
                                        </td>
                                        <td>{{ date('d - F - Y', strtotime($item->tglabsen)) }}</td>
                                        <td>{{ $item->jammasuk }}</td>
                                        <td>{{ $item->jampulang }}</td>
                                        <td>{{ $item->status_riwayat }}</td>
                                        <td>{{ $item->status_pulang }}</td>
                                        <td>{{ $item->keterangan }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            {{-- <tfoot>
                                <tr class="text-center font-weight-bold">
                                    <th>No</th>
                                    <th>Kode Guru</th>
                                    <th>Nama Guru</th>
                                    <th>Tanggal Absen</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Pulang</th>
                                    <th>Status</th>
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
