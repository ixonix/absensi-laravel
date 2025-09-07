@extends('layouts.app-dashboard')
@section('guru', 'active')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style=" border-radius: 20px;   background-color: rgb(207, 207, 207)"">
                        <div class=" card-header">
                    {{-- <h5>Dashboard</h5> --}}
                </div>
                <div class="card-body">
                    <h3 class="text-center font-weight-bold">
                        HAPUS DATA GURU
                    </h3>
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div style="border-radius: 40px; background-color: rgb(207, 207, 207)" class="card">
                    <div class="card-header">
                        {{-- <h5>Dashboard</h5> --}}
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('guru.destroy', $hapusguru) }}" class="form-horizontal"
                            enctype="multipart/form-data">
                            @csrf
                            @method('DELETE')

                            <div class="row">
                                <h6 class="col-form-label font-weight-bold ml-4">Kode Guru</h6>
                                <div class="col-3">
                                    <div class="form-group">
                                        <input style="background: rgb(255, 255, 255);"
                                            class="form-control text-center font-weight-bold ml-4" type="text" disabled
                                            value="{{ $hapusguru->kodeguru }}">
                                    </div>
                                </div>

                                <h6 class="col-form-label font-weight-bold ml-4">Nama</h6>
                                <div class="col-3">
                                    <div class="form-group">
                                        <input style="background: rgb(255, 255, 255);"
                                            class="form-control text-center font-weight-bold ml-4" type="text" disabled
                                            value="{{ $hapusguru->nama }}">
                                    </div>
                                </div>

                                <h6 class="col-form-label font-weight-bold ml-4">Alamat</h6>
                                <div class="col-3">
                                    <div class="form-group">
                                        <input style="background: rgb(255, 255, 255);"
                                            class="form-control text-center font-weight-bold ml-4" type="text" disabled
                                            value="{{ $hapusguru->alamat }}">
                                    </div>
                                </div>
                            </div>


                            <div class="text-right">
                                <button style="background-color: green" class="btn font-weight-bold btn-round btn-lg "
                                    type="submit">HAPUS</button>
                                <a href="{{ route('guru.index') }}"
                                    class="btn bg-danger font-weight-bold btn-round btn-lg ">BACK</a>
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
