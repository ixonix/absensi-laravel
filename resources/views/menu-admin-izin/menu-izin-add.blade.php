@extends('layouts.app-dashboard')
@section('izin', 'active')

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
                            TAMBAH IZIN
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
                        <form method="POST" action="{{ url('izinsimpan') }}" class="form-horizontal"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            {{-- <div class="form-row"> --}}
                            <div class="row mt-5">
                                <h6 for="tglizin" class="col-sm-2 col-form-label font-weight-bold">Tanggal
                                    Izin : </h6>
                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <input type="date" class="form-control font-weight-bold" id="tglizin" name="tglizin"
                                            value="{{ $tglizin->format('Y-m-d') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <h6 for="tglkembali" class="col-sm-2 col-form-label font-weight-bold">Tanggal Kembali :
                                </h6>
                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <input type="date" class="form-control font-weight-bold" id="tglkembali"
                                            name="tglkembali" value="{{ $tglkembali }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <h6 for="nama_id" class="col-sm-2 col-form-label font-weight-bold">Nama
                                    Guru : </h6>
                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <select class="custom-select custom-select-sm" name="nama_id" id="nama_id"
                                            style="border-radius: 25px" required>
                                            <option class="font-weight-bold" selected disabled value="">- Pilih Guru -
                                            </option>
                                            @foreach ($agtguru as $agt)
                                                <option class="font-weight-bold" value="{{ $agt->id }}">
                                                    {{ $agt->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <h6 for="keterangan" class="col-sm-2 col-form-label font-weight-bold">Keterangan : </h6>
                                <div class="col-sm-10">
                                    <div class="form-group">
                                        <textarea type="input" class="form-control font-weight-bold" id="keterangan"
                                            name="keterangan" value="" placeholder="Keterangan" required></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-right">
                                <button type="submit"
                                    class="btn btn-success font-weight-bold btn-round btn-lg ">SIMPAN</button>
                                <a href="{{ url('izin') }}"
                                    class="btn bg-danger font-weight-bold btn-round btn-lg ">BACK</a>
                            </div>

                        </form>
                        <div class="mt-4">
                            <p class="text-left font-weight-bold">NOTE :<br>1. Jika izin Cuti/Libur maka Keterangan ditulis
                                IZIN-CUTI//keterangan<br>2. Jika izin Sakit maka Keterangan ditulis
                                IZIN-SAKIT//keterangan<br>3. Jika
                                izin Keterangan maka Ket ditulis IZIN-KEGIATAN//keterangan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets-dashboard/js/core/jquery.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/core/bootstrap.min.js') }}"></script>
    {{-- @endsection
@section('script')
    <script>
        $('#table').DataTable();
    </script> --}}

@endsection
