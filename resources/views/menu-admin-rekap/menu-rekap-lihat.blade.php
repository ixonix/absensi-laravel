@extends('layouts.app-dashboard')
@section('rekap', 'active')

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
                            REKAP GURU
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
                    {{-- <div class="card-header">
                        <form action="{{ url('search-rekap') }}" method="POST">
                            @csrf
                            <br>
                            <div class="row">
                                <div class="col-md-5 ml-5 pr-1">
                                    <div class="form-group">
                                        <span for="date" class="font-weight-bold text-center"> Tanggal Awal</span>
                                        <input style="background-color: rgb(248, 150, 133)" type="date"
                                            class="form-control" id="fromDate" name="fromDate" required>
                                    </div>
                                </div>

                                <div class="col-md-5 ml-2 pr-1">
                                    <div class="form-group">
                                        <span for="date" class="font-weight-bold"> Tanggal Akhir</span>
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
                    </div> --}}
                    <div>
                        <form action="{{ url('search-rekap') }}" method="POST">
                            @csrf
                            <br>

                            <div class="row">
                                <div class="col-md-5 ml-5 pr-1">
                                    <div class="form-group">
                                        <span for="date" class="font-weight-bold text-center"> Tanggal Awal</span>
                                        <input style="background-color: rgb(248, 150, 133)" type="date"
                                            class="form-control" id="fromDate" name="fromDate" required>
                                    </div>
                                </div>

                                <div class="col-md-5 ml-2 pr-1">
                                    <div class="form-group">
                                        <span for="date" class="font-weight-bold"> Tanggal Akhir</span>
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
                                    {{-- <th class="text-center font-weight-bold">No</th> --}}
                                    <th class="text-center font-weight-bold">Kode Guru</th>
                                    <th class="text-center font-weight-bold">Nama Guru</th>
                                    <th class="text-center font-weight-bold">Masuk</th>
                                    <th class="text-center font-weight-bold">Telat</th>
                                    <th class="text-center font-weight-bold">Izin</th>
                                    <th class="text-center font-weight-bold">Pulang Awal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dtlihat as $item)
                                    <tr class="text-center font-weight-bold">
                                        <td class="text-center font-weight-bold">{{ $item->kodeguru }}</td>
                                        <td class="text-left font-weight-bold">{{ $item->nama }}</td>
                                        <td>
                                            @php
                                                $masuk = DB::table('riwayat')
                                                    ->where('guru_id', '=', $item->id)
                                                    ->where('status_riwayat', '=', 'Masuk-Tepat')
                                                    ->count();
                                                echo $masuk;
                                            @endphp
                                        </td>
                                        <td>
                                            @php
                                                $telat = DB::table('riwayat')
                                                    ->where('guru_id', '=', $item->id)
                                                    ->where('status_riwayat', '=', 'Masuk-Telat')
                                                    ->count();
                                                echo $telat;
                                            @endphp
                                        </td>
                                        <td>
                                            @php
                                                $izin = DB::table('izin')
                                                    ->where('guru_id', '=', $item->id)
                                                    ->count();
                                                echo $izin;
                                            @endphp
                                        </td>
                                        <td>
                                            @php
                                                $pulang = DB::table('riwayat')
                                                    ->where('guru_id', '=', $item->id)
                                                    ->where('status_pulang', '=', 'PulangAwal')
                                                    ->count();
                                                echo $pulang;
                                            @endphp
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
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
