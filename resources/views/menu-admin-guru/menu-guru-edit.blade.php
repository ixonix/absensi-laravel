@extends('layouts.app-dashboard')
@section('guru', 'active')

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
                            UPDATE DATA GURU
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="row">
            <div class="col-md-12 ">
                <div style="border-radius: 40px; background-color: rgb(207, 207, 207)" class="card active">
                    <div class="card-body">
                        <form method="POST" action="{{ route('guru.update', $editguru->id) }}" class="form-horizontal"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <div class="row mt-3">
                                <h6 class="col-sm-2 col-form-label  font-weight-bold">Kode Guru : </h6>

                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <input type="text" class="form-control font-weight-bold"
                                            placeholder="Masukkan Kode Guru" name="kodeguru"
                                            value="{{ $editguru->kodeguru }}">
                                        @if ($errors->has('kodeguru'))
                                            <small class="text-sm text-danger">{{ $errors->first('kodeguru') }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="col-sm-2 col-form-label  font-weight-bold">Nama : </h6>

                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <input type="text" class="form-control font-weight-bold"
                                            placeholder="Masukkan Nama Guru" name="nama" value="{{ $editguru->nama }}">
                                        @if ($errors->has('nama'))
                                            <small class="text-sm text-danger">{{ $errors->first('nama') }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="col-sm-2 col-form-label  font-weight-bold">Tempat Lahir : </h6>

                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <input type="text" class="form-control font-weight-bold"
                                            placeholder="Masukkan Tempat Lahir Guru" name="tempatlahir"
                                            value="{{ $editguru->tempatlahir }}">
                                        @if ($errors->has('tempatlahir'))
                                            <small class="text-sm text-danger">{{ $errors->first('tempatlahir') }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <h6 for="tgllahir" class="col-sm-2 col-form-label font-weight-bold">Tanggal
                                    Lahir :
                                </h6>
                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <input type="text" class="form-control font-weight-bold" id="tgltgllahir"
                                            name="tgltgllahir"
                                            value="Tanggal Lahir Sebelumnya {{ $editguru->tgllahir->format('d-m-Y') }}"
                                            readonly><br>
                                        <p>*Isilah Data Sesuai Tanggal Lahir Diatas Jika Tidak Akan Mengubah Tanggal Lahir
                                            Guru
                                        </p>
                                        <input type="date" class="form-control font-weight-bold" id="tgllahir"
                                            name="tgllahir" value="{{ $editguru->tgllahir }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="col-sm-2 col-form-label  font-weight-bold">Email : </h6>

                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <input type="text" class="form-control font-weight-bold"
                                            placeholder="Masukkan Email Guru" name="email" value="{{ $editguru->email }}">
                                        @if ($errors->has('email'))
                                            <small class="text-sm text-danger">{{ $errors->first('email') }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="col-sm-2 col-form-label  font-weight-bold">Alamat : </h6>

                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <input type="text" class="form-control font-weight-bold"
                                            placeholder="Masukkan Alamat Guru" name="alamat"
                                            value="{{ $editguru->alamat }}">
                                        @if ($errors->has('alamat'))
                                            <small class="text-sm text-danger">{{ $errors->first('alamat') }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="col-sm-2 col-form-label  font-weight-bold">No.Hp : </h6>
                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <input type="text" class="form-control font-weight-bold"
                                            placeholder="Masukkan No.HP" name="nohp" value="{{ $editguru->nohp }}">
                                        @if ($errors->has('nohp'))
                                            <small class="text-sm text-danger">{{ $errors->first('nohp') }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <button style="background-color: green" class="btn font-weight-bold btn-round btn-lg "
                                    type="submit">SIMPAN</button>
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
