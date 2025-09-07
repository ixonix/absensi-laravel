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
                        CETAK SEMUA ID CARD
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
                    <div class="card-body">
                        <div id="cetak">
                            @foreach ($dtguru as $item)
                                <div id="ctak">
                                    <div class="card mb-3 mt-5 ml-5 border border-dark" style="max-width: 540px;">
                                        <div class="row no-gutters">
                                            <div class="col-md-3 text-center mt-3" style="background: white;">
                                                <img src="data:image/png;base64,{{ \DNS2D::getBarcodePNG($item->kodeguru, 'QRCODE') }}"
                                                    alt="barcode" style="width: 100px;" />
                                            </div>
                                            <div class="col-md-9"
                                                style="background: rgb(255, 114, 20); color: white;">
                                                <div class="card-body">
                                                    <h5 class="card-title text-center">{{ $item->kodeguru }}</h5>
                                                    <hr color="white" style="margin-top: -10px;">
                                                    <p class="card-text">Nama : {{ $item->nama }}</p>
                                                    <p class="card-text">Email : {{ $item->email }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-right">
                            <button id="btnCetak" class="btn btn-info font-weight-bold btn-round btn-lg ">CETAK</button>
                            <a href="{{ route('guru.index') }}"
                                class="btn bg-danger font-weight-bold btn-round btn-lg ">BACK</a>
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
@section('script')

    <script>
        $('#btnCetak').on('click', function() {
            var printContent = document.getElementById('cetak').innerHTML;
            var originalContent = document.body.innerHTML;

            // tampilkan jendela cetak
            document.body.innerHTML = printContent;
            window.print(); // membuka jendela cetak

            // Mengembalikan ke halamab induk
            document.body.innerHTML = originalContent;
            window.location.reload(true); //merefresh halaman dengan isi asli
        })
    </script>

@endsection
