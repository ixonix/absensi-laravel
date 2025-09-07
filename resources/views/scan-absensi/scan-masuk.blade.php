@extends('scan-absensi.scan-dashboard')

@section('style')
    <style>
        #watch {
            color: rgb(252, 150, 65);
            position: absolute;
            z-index: 1;
            height: 40px;
            width: 700px;
            overflow: show;
            margin: auto;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            font-size: 10vw;
            -webkit-text-stroke: 3px rgb(210, 65, 36);
            text-shadow: 4px 4px 10px rgba(210, 65, 36, 0.4),
                4px 4px 20px rgba(210, 45, 26, 0.4),
                4px 4px 30px rgba(210, 25, 16, 0.4),
                4px 4px 40px rgba(210, 15, 06, 0.4),

        }

        body {
            max-width: 100%;
            overflow-x: hidden;
        }

    </style>
@endsection
<div class="body">
    @section('main')
        <div class="container">
            <div class="row justify-content-center mt-2">
                <div class="bayangan" class="col-md-5">

                    <div class="form-group">
                        <center>
                            <h6><span id="tanggalwaktu"></span></h6>
                            <h5 id="jam" style="font-size: 50px"></h5>
                        </center>
                    </div>
                    <div class="card-header bg-transparent mb-0">
                        <h5 class="text-center"><span class="font-weight-bold text-black">Scan Masuk</span></h5>
                    </div>
                    <div class="card-body">

                        <video id="preview" width="400" height="400"></video>
                        <div class="form-group">
                            <input type="text" id="qrcode" class="form-control" name="qrcode[]" readonly>
                            <input type="hidden" id="codeqr" class="form-control" name="codeqr[]">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('main2')
        <div class="content">
            <div class="row">
                <div class="col-md-12">
                    <div style="border-radius: 20px; background-color: rgb(221, 218, 218)" class="card active">
                        <div class="card-header">
                            <h4 class="card-title  font-weight-bold text-center">Data Guru </h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('scan-masuk') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    {{-- <div class="col-md-6 col-sm-12 mb-3"> --}}
                                    {{-- <label for="email">id</label> --}}
                                    {{-- <input type="hidden" class="form-control" id="guru_id" name="guru_id[]" value="-" readonly> --}}
                                    <input type="hidden" class="form-control" id="idguru" name="idguru[]" value="">
                                    {{-- </div> --}}
                                    <div class="col-6 mb-3">
                                        <label class="font-weight-bold" for="email">Nama</label>
                                        <input type="text" class="form-control  font-weight-bold" id="nama" name="nama[]"
                                            value="-" readonly>

                                        <input type="hidden" value="-" id="nnama" name="nnama">
                                        @if ($errors->has('nnama'))
                                            <small class="text-sm text-danger">{{ $errors->first('nnama') }}</small>
                                        @endif
                                    </div>
                                    <div class="col-6 mb-3 form-group">
                                        <label class="font-weight-bold" for="email">Email</label>
                                        <input type="text" class="form-control  font-weight-bold" id="email" name="email[]"
                                            value="-" readonly>

                                        <input type="hidden" value="-" id="nemail" name="nemail">
                                        @if ($errors->has('nemail'))
                                            <small class="text-sm text-danger">{{ $errors->first('nemail') }}</small>
                                        @endif
                                    </div>
                                </div>
                                {{-- <div class="form-row">

                            </div> --}}
                                {{-- <div class="form-row">
                                <div class="col-md-6 col-sm-12 mb-3">
                                    <label for="alamat">Alamat</label>
                                    <input type="text" class="form-control" id="alamat" name="alamat[]" value="-" readonly>
                                    <input type="hidden" value="-" id="nalamat" name="nalamat">
                                    @if ($errors->has('nalamat'))
                                        <small class="text-sm text-danger">{{ $errors->first('nalamat') }}</small>
                                    @endif
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-6 col-sm-12 mb-3">
                                    <label for="nohp">No. Hp</label>
                                    <input type="text" class="form-control" id="nohp" name="nohp[]" value="-" readonly>
                                    <input type="hidden" value="-" id="nnohp" name="nnohp">
                                    @if ($errors->has('nnohp'))
                                        <small class="text-sm text-danger">{{ $errors->first('nnohp') }}</small>
                                    @endif
                                </div>
                            </div> --}}
                                {{-- <td style="text-align: center;">
                                <input type="checkbox" name="cekmasuk[]" value=""><label for="masuk">Masuk</label>
                                <input type="checkbox" name="cekpulang[]" value=""><label for="pulang">Pulang</label>
                            </td> --}}
                                <div class="row">
                                    <button type="submit" name="btnMasuk"
                                        class="btn btn-success btn-lg btn-block ml-5 mr-5">Masuk</button>
                                    {{-- <button type="submit" name="btnPulang"
                                    class="btn btn-danger btn-lg btn-block ml-5 mr-5">Pulang</button> --}}
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('main3')
        <div class="content">
            <div class="row">
                <div class="col-md-12">
                    <div style="border-radius: 20px; background-color: rgb(221, 218, 218)" class="card active">
                        <div class="card-header">
                            <h4 class="card-title font-weight-bold text-center">Daftar Hadir Guru Hari Ini</h4>
                        </div>
                        <div class="card-body">

                            <div class="toolbar">
                                <!--        Here you can write extra buttons/actions for the toolbar              -->
                            </div>
                            <table id="table" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr style="font-size: 14px">
                                        {{-- <th>No</th> --}}
                                        <th class="font-weight-bold text-center">Nama Guru</th>
                                        {{-- <th>Tanggal Masuk</th> --}}
                                        <th class="font-weight-bold text-center">Jam Masuk</th>
                                        <th class="font-weight-bold text-center">Jam Pulang</th>
                                        <th class="font-weight-bold text-center">Status</th>
                                        {{-- <th>Action</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dtabsensi as $item)
                                        <tr>
                                            {{-- <td>{{ $item->id }}</td> --}}
                                            <td class=" font-weight-bold">
                                                {{ $item->nama }}
                                            </td>
                                            {{-- <td>{{ date('j - F - Y', strtotime($item->tglmasuk)) }}</td> --}}
                                            <td class="font-weight-bold text-center">{{ $item->jammasuk }}</td>
                                            <td class="font-weight-bold text-center">{{ $item->jampulang }}</td>
                                            <td class="font-weight-bold text-center">{{ $item->status_absen }}</td>
                                            {{-- <td>
                                            <a href="{{ route('absensi.edit', $item->id) }}" rel="tooltip"
                                                title="View Profile" class="btn btn-info btn-link btn-xs">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td> --}}
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Script Instascan --}}
        <script src="{{ asset('js/instascan.min.js') }}"></script>
        <script src="{{ asset('js/jquery.min.js') }}"></script>

    @endsection
</div>
@section('script')
    {{-- <script src="{{ asset('js/time.js') }}"></script> --}}
    {{-- JS Tanggal --}}
    <script>
        var tw = new Date();
        if (tw.getTimezoneOffset() == 0)(a = tw.getTime() + (7 * 60 * 60 * 1000))
        else(a = tw.getTime());
        tw.setTime(a);
        var tahun = tw.getFullYear();
        var hari = tw.getDay();
        var bulan = tw.getMonth();
        var tanggal = tw.getDate();
        var hariarray = new Array("Minggu,", "Senin,", "Selasa,", "Rabu,", "Kamis,", "Jum'at,", "Sabtu,");
        var bulanarray = new Array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September",
            "Oktober", "Nopember", "Desember");
        document.getElementById("tanggalwaktu").innerHTML = hariarray[hari] + " " + tanggal + " " + bulanarray[bulan] +
            " " + tahun;
    </script>
    <script>
        $('#table').DataTable();
    </script>

    {{-- JS Time --}}
    <script type="text/javascript">
        window.onload = function() {
            jam();
        }

        function jam() {
            var a = document.getElementById('jam'),
                d = new Date(),
                h, m, s;
            h = d.getHours();
            m = set(d.getMinutes());
            s = set(d.getSeconds());

            a.innerHTML = h + ":" + m + ":" + s;

            setTimeout('jam()', 1000);
        }

        function set(a) {
            a = a < 10 ? '0' + a : a;
            return a;
        }
    </script>

    {{-- Menampilkan data saat qr code di scan --}}
    <script type="text/javascript">
        // Menscan qrcode dan menampilakn data saat scan qrcode
        let scanner = new Instascan.Scanner({
            video: document.getElementById('preview')
        });
        scanner.addListener('scan', function(content) {
            // window.open(content);

            // Menampilakn nilai kode guru saat scan qrcode
            $("#qrcode").val(content);
            // alert("QR CODE Berhasil Dibaca");

            // Kondisi untuk mencari apakah ada nilai yang ada di dalam input id qrcode
            if ($("#qrcode").val(content) != null) {
                var nURL = "{{ url('caridata') }}";
                var nId = $('#qrcode').val();
                $.get(nURL + '/' + nId, function(data) {
                        $.each(data, function(key, value) {
                            if (value.kodeguru != '') {
                                $('#idguru').val(value.id);
                                // $('#guru_id').val(value.id);
                                $('#codeqr').val(value.kodeguru);
                                $('#nama').val(value.nama);
                                $('#nnama').val(value.nama);
                                $('#email').val(value.email);
                                $('#nemail').val(value.email);
                                // $('#alamat').val(value.alamat);
                                // $('#nalamat').val(value.alamat);
                                // $('#nohp').val(value.nohp);
                                // $('#nnohp').val(value.nohp);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Konfirmasi',
                                    text: 'Kode Guru tidak ditemukan',
                                })
                                $('#idguru').val(null);
                                // $('#guru_id').val(null);
                                $('#qrcode').val(null);
                                $('#codeqr').val(null);
                                $('#nama').val(null);
                                $('#nnama').val(null);
                                $('#email').val(null);
                                $('#nemail').val(null);
                                // $('#alamat').val(null);
                                // $('#nalamat').val(null);
                                // $('#nohp').val(null);
                                // $('#nnohp').val(null);
                                $('#codeqr').focus();
                            }

                        })
                    })
                    .fail(function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Konfirmasi',
                            text: 'Format kode Guru yang di scan salah',
                        })
                        $('#idguru').val(null);
                        // $('#guru_id').val(null);
                        $('#qrcode').val(null);
                        $('#codeqr').val(null);
                        $('#nama').val(null);
                        $('#nnama').val(null);
                        $('#email').val(null);
                        $('#nemail').val(null);
                        // $('#alamat').val(null);
                        // $('#nalamat').val(null);
                        // $('#nohp').val(null);
                        // $('#nnohp').val(null);
                        $('#codeqr').focus();
                    })
                content.preventDefault();
            }
        });

        // Menfungsikan camera atau menghidupkan camera
        Instascan.Camera.getCameras().then(function(cameras) {

            if (cameras.length > 0) {
                scanner.start(cameras[0]);
            } else {
                console.error('No cameras found');
            }
        }).catch(function(e) {
            console.error(e);
        });
    </script>


@endsection
