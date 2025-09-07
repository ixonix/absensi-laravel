<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">


<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    {{-- Bootstrap CSS --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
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

    </style>
    {{-- Sweetalert --}}
    <link rel="stylesheet" href="{{ asset('sweetalert2/sweetalert2.min.css') }}">
    @yield('style')

    <title>SCAN ABSEN</title>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        {{-- <a class="navbar-brand" href="#">Perpustakaan Daerah</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button> --}}

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                @foreach ($listmenu as $mn)
                    <li @if ($mn[0] == $hal) class= "nav-item active bg-danger
                    rounded"@else
                        class="nav-item"
                @endif>
                <a class="nav-link" href="{{ $mn[1] }}">{{ $mn[0] }} <span
                        class="sr-only">(current)</span></a>
                </li>
                @endforeach

            </ul>
            {{-- <form class="form-inline my-2 my-lg-0">
                <a class="btn btn-success" href="{{ url('home') }}" role="button">LOGIN</a>
                {{-- <a href=""
                    class="list-group-item list-group-item-action list-group-item-success">LOGIN</a> --}}
            </form> --}}
        </div>
    </nav>
    <div class="row">
        <div class="col-6">
            @yield('main')

        </div>
        <div class="col-6 mt-3">
            @yield('main2')
            <div class="mt-3">
                @yield('main3')
            </div>
        </div>
    </div>

    {{-- <div class="row">
        <div class="col-12">

        </div>
    </div> --}}


    {{-- <div class="container-fluid fixed-bottom m-0" style="background: black; font-size: 20px; color: white">
        <div class="container text-center p-2">
            <div class="row">
                <h6 style="color: white; margin-bottom: 0%;"><small>Create By : [ Perwira Alam Shah ] @2021</small></h6>
            </div>
        </div>
    </div> --}}


    {{-- Bootstrap JS --}}
    <script src="{{ asset('bootstrap/js/jquery-3.5.1.slim.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('bootstrap/js/popper.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('js/instascan.min.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('sweetalert2/sweetalert2.min.js') }}"></script>
    {{-- <script src="{{ asset('js/time.js') }}"></script> --}}
    <script>
        @if (session('pesan'))
            Swal.fire({
            icon: 'success',
            title: 'Konfirmasi',
            text: '{{ session('pesan') }}',
            })
        @endif
        @if (session('pesanslh'))
            Swal.fire({
            icon: 'error',
            title: 'Konfirmasi',
            text: '{{ session('pesanslh') }}',
            })
        @endif
    </script>
    @yield('script')
</body>

</html>
