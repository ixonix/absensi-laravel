@extends('layouts.app-dashboard')
@section('dashboard', 'active')

@section('content')

    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style=" border-radius: 20px;  background-color: rgb(207, 207, 207)">
                    <div class="card-header">
                        {{-- <h5>Dashboard</h5> --}}
                    </div>
                    <div class="card-body">
                        <h3 class="text-center font-weight-bold">
                            SELAMAT DATANG DI HALAMAN DASHBOARD ABSENSI SEKOLAH
                        </h3>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="content-hitung">
        <div class="row">
            <div class="col-md-6">
                <div class="card-body">
                    <div id="cetak">
                        <div class="row no-gutters">
                            <div class="col-12 text-center"
                                style="background: white;border-radius: 40px; background-color: rgb(207, 207, 207)">
                                <h3 class="mt-4"><i class="fas fa-users"></i> <b>GURU
                                        : {{ $hitungguru }}</b></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-body">
                    <div id="cetak">
                        <div class="row no-gutters">
                            <div class="col-12 text-center"
                                style="background: white;border-radius: 40px; background-color: rgb(207, 207, 207)">
                                <h3 class="mt-4"><i class="fas fa-calendar-alt"></i> <b>ABSEN HARI INI
                                        : {{ $absenhariini }}</b></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div style="border-radius: 40px; background-color: rgb(207, 207, 207)" class="card active">
                    <h4 class="font-weight-bold card-title text-center"> ABSEN MASUK HARI INI</h4>
                    <div class="card-body">

                        <div class="toolbar">
                            <!--        Here you can write extra buttons/actions for the toolbar              -->
                        </div>
                        <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead class=" text-primary text-sm-center" style="font-size: 11px;">
                                <tr style="font-size: 14px">
                                    <th class="text-center font-weight-bold">Nama Guru</th>
                                    {{-- <th class="text-center font-weight-bold">Tanggal Masuk</th> --}}
                                    <th class="text-center font-weight-bold">Jam Masuk</th>
                                    <th class="text-center font-weight-bold">Jam Pulang</th>
                                    <th class="text-center font-weight-bold">Status</th>
                                    <th class="text-center font-weight-bold">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dtabsensi as $item)
                                    <tr class="text-center font-weight-bold">
                                        {{-- <td>{{ $item->id }}</td> --}}
                                        <td class="text-left">
                                            {{ $item->nama }}
                                        </td>
                                        {{-- <td>{{ date('j - F - Y', strtotime($item->tglmasuk)) }}</td> --}}
                                        <td>{{ $item->jammasuk }}</td>
                                        <td>{{ $item->jampulang }}</td>
                                        <td>{{ $item->status_absen }}</td>
                                        <td><a href="{{ route('absensi.edit', $item->id) }}" rel="tooltip" title="EDIT"
                                                class="btn btn-round btn-success btn-icon btn-sm edit mt-1">
                                                <i class="fas fa-edit"></i>
                                            </a></td>
                                    </tr>
                                @endforeach

                            </tbody>
                            {{-- <tfoot>
                                <tr>
                                    <th class="text-center font-weight-bold">Nama Guru</th>
                                    <th class="text-center font-weight-bold">Tanggal Masuk</th>
                                    <th class="text-center font-weight-bold">Jam Masuk</th>
                                    <th class="text-center font-weight-bold">Jam Pulang</th>
                                    <th class="text-center font-weight-bold">Status</th>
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
