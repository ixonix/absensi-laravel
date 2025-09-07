@extends('layouts.app-dashboard')
@section('dashboard', 'active')

@section('content')

    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        {{-- <h5>Dashboard</h5> --}}
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('absensi.update', $dtabsensi->id) }}" class="form-horizontal"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <h3 class="text-center">
                                Apakah Guru Ingin Izin Pulang Lebih Awal
                            </h3>
                            <div class="text-left">
                                {{-- <input type="text" class="form-control" id="idguru" name="idguru[]" value=""> --}}
                                {{-- Nama : {{ $dtabsensi->guru->nama }} <br> --}}
                                {{-- Tanggal : {{ date('j - F - Y', strtotime($dtabsensi->tglmasuk)) }} <br> --}}
                                {{-- Jam Masuk : {{ $dtabsensi->status_absen }} --}}
                                <div class="row">
                                    <h6 class="col-sm-2 col-form-label  font-weight-bold">Nama : </h6>

                                    <div class="col-sm-10">
                                        <div class="form-group">
                                            <input type="text" class="form-control font-weight-bold"
                                                placeholder="Masukkan Nama Guru" name="nama"
                                                value="{{ $dtabsensi->guru->nama }}" readonly>
                                            {{-- @if ($errors->has('nama'))
                                                <small class="text-sm text-danger">{{ $errors->first('nama') }}</small>
                                            @endif --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <h6 class="col-sm-2 col-form-label  font-weight-bold">Tanggal : </h6>

                                    <div class="col-sm-10">
                                        <div class="form-group">
                                            <input type="text" class="form-control font-weight-bold"
                                                placeholder="Masukkan Nama Guru" name="nama"
                                                value="{{ date('j - F - Y', strtotime($dtabsensi->tglmasuk)) }}" readonly>
                                            {{-- @if ($errors->has('nama'))
                                                <small class="text-sm text-danger">{{ $errors->first('nama') }}</small>
                                            @endif --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <h6 class="col-sm-2 col-form-label  font-weight-bold">Jam Masuk : </h6>

                                    <div class="col-sm-10">
                                        <div class="form-group">
                                            <input type="text" class="form-control font-weight-bold"
                                                placeholder="Masukkan Nama Guru" name="nama"
                                                value="{{ $dtabsensi->status_absen }}" readonly>
                                            {{-- @if ($errors->has('nama'))
                                                <small class="text-sm text-danger">{{ $errors->first('nama') }}</small>
                                            @endif --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <h6 for="keterangan" class="col-sm-2 col-form-label font-weight-bold">Keterangan /
                                        Alasan : </h6>
                                    <div class="col-sm-10">
                                        <div class="form-group">
                                            <textarea type="input" class="form-control font-weight-bold" id="keterangan"
                                                name="keterangan" value="" placeholder="Keterangan" required></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <button class="btn btn-success" type="submit">YA</button>
                                <a href="{{ route('absensi.index') }}" class="btn btn-info">TIDAK</a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets-dashboard/js/core/jquery.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/core/bootstrap.min.js') }}"></script>
@endsection
