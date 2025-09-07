<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- <title>{{ config('app.name', 'Dashboard') }}</title> --}}
    <title>Dashboard</title>
    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    {{-- Now UI Tamplate --}}
    <!--     Fonts and icons     -->
    <link href="{{ url('https://fonts.googleapis.com/css?family=Montserrat:400,700,200') }}" rel="stylesheet" />
    <!-- CSS Files -->
    <link href="{{ asset('assets-dashboard/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets-dashboard/css/now-ui-dashboard.css?v=1.5.0') }}" rel="stylesheet" />
    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link href="{{ asset('assets-dashboard/demo/demo.css') }}" rel="stylesheet" />

    {{-- Fontawesome --}}
    <script src="{{ url('https://kit.fontawesome.com/4cf585e094.js') }}" crossorigin="anonymous"></script>

    {{-- CSS Sweetalert 2 --}}
    <link rel="stylesheet" href="{{ asset('sweetalert2/sweetalert2.min.css') }}">

    {{-- CSS DataTables --}}
    <link href="{{ asset('DataTables/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    <style>
        body {
            overflow: hidden;
        }

        a {
            border-radius: 10px;
            list-style-type: none;
            background-color: rgb(245, 42, 6);
            padding-bottom: 10px;
            padding-top: 10px;
            padding-left: 10px;
            padding-right: 10px;
            transition: .4s;
        }

        a.active {
            border-radius: 20px;
            background: rgb(253, 154, 137);
            content: '\ed8b';
            border: 5px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 20px;
        }

        a:hover:not(.acc) {
            border-radius: 4px;
            background: orangered;
            color: black;
            text-decoration: none;
            transition: .9s;

            button {
                border-radius: 10px;
                list-style-type: none;
                background-color: #f01a1a;
                padding-bottom: 10px;
                padding-top: 10px;
                padding-left: 10px;
                padding-right: 10px;
                transition: .4s;
            }

            button.active {
                border-radius: 20px;
                background: tomato;
                color: #1b1b1b;
                border: 5px;
                border-radius: 20px;
                text-decoration: none;
                font-size: 20px;
            }

            button:hover:not(.acc) {

                border-radius: 4px;
                background: orangered;
                color: black;
                text-decoration: none;
                transition: .9s;
            }

            div {
                border-radius: 20px;
                list-style-type: none;
                background-color: #323131;
                border: 0px;
                padding-bottom: 10px;
                padding-top: 10px;
                padding-left: 10px;
                padding-right: 10px;
                transition: .4s;
            }

            div.active {
                border-radius: 40px;
                color: seagreen;
                border: 5px;
                text-decoration: none;

            }

            div:hover:not(.acc) {

                border-radius: 20px;
                background: rgb(36, 34, 34);
                color: black;
                text-decoration: none;
                transition: .4s;
            }

            li {
                border-radius: 70px;
                list-style-type: none;
                padding-bottom: 10px;
                padding-top: 10px;
                padding-left: 10px;
                padding-right: 10px;
                transition: .3s;
            }

            li.active {
                border-radius: 80px;
            }

            li:hover:not(.acc) {
                border-radius: 8px;
                background: orangered;
                color: black;
                text-decoration: none;
                transition: .3s;
            }

            input {
                border: 2px;
                border-radius: 14px;
                list-style-type: none;
                margin: 0;
                padding: 0;
                width: 20px;
                background-color: #E0E0E0;
                border: 0px;
                padding-bottom: 10px;
                padding-top: 10px;
                padding-left: 10px;
                padding-right: 10px;
                transition: .4s;
                transition-timing-function: .10s;
            }

            input.active {
                background-color: white;
                color: #606060;
                border: 0px;
                border-radius: 13px;
                text-decoration: none;
            }

            input:hover:not(.acc) {

                border-radius: 17px;
                background-color: tomato;
                color: rgb(14, 14, 14);
                text-decoration: none;
                padding-bottom: 10px;
                padding-top: 10px;
                padding-left: 10px;
                padding-right: 10px;

                transition: .4s;
                transition-timing-function: .10s;
                border: 0px;
            }

            img {
                border-radius: 30px;
                list-style-type: none;
                padding-bottom: 10px;
                padding-top: 10px;
                padding-left: 10px;
                padding-right: 10px;

                transition: .4s;
            }

            img.active {
                border-radius: 30px;
            }

            img:hover:not(.acc) {

                border-radius: 50px;
                background: rgb(34, 34, 33);
                color: black;
                text-decoration: none;
                transition: .9s;
            }

            nav {
                border-radius: 20px;
                list-style-type: none;
                background-color: #323131;
                border: 0px;
                padding-bottom: 10px;
                padding-top: 10px;
                padding-left: 10px;
                padding-right: 10px;
                transition: .4s;
            }

            nav.active {
                border-radius: 40px;
                color: seagreen;
                border: 5px;
                text-decoration: none;

            }

            nav:hover:not(.acc) {

                border-radius: 20px;
                background: rgb(36, 34, 34);
                color: black;
                text-decoration: none;


                transition: .4s;
            }

            font {
                font: italic;
                font-weight: bold;
            }

    </style>

</head>

<body>

    <div class="wrapper ">
        <div class="sidebar font-weight-bold" data-color="orange">
            <div class="logo">
                {{-- <a href="#" class="simple-text logo-mini">
                    
                </a> --}}
                {{-- target blank berfungsi untuk membuka tab baru saat mengeklik link --}}
                <a href="{{ url('absen-guru') }}" target="_blank" class="simple-text logo-normal text-center"
                    style="font-size: 20px">
                    SMKN 1 MALANG
                </a>
            </div>
            <div class="sidebar-wrapper" id="sidebar-wrapper">
                <ul class="nav">
                    <li class="text-center text-white">
                        <h6><span id="tanggalwaktu"></span></h6>
                        <h6 id="jam" style="font-size: 20px"></h6>
                    </li>
                    <li class="@yield('dashboard')">
                        <a href="{{ url('home') }}">
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="@yield('guru')">
                        <a href="{{ route('guru.index') }}">
                            <i class="fas fa-users"></i>
                            <p>Data Guru</p>
                        </a>
                    </li>
                    <li class="@yield('izin')">
                        <a href="{{ url('izin') }}">
                            <i class="fas fa-calendar-alt"></i>
                            <p>Izin Guru</p>
                        </a>
                    </li>
                    <li class="@yield('riwayat')">
                        <a href="{{ route('riwayat.index') }}">
                            <i class="fas fa-file-alt"></i>
                            <p>Laporan</p>
                        </a>
                    </li>
                    {{-- <li class="@yield('rekap')">
                        <a href="{{ url('rekap') }}">
                            <i class="fas fa-file-alt"></i>
                            <p>Rekap</p>
                        </a>
                    </li> --}}
                    <li>

                        <a class="#" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}<i class="fas fa-sign-out-alt"></i>
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        {{-- <p>Log Out</p> --}}

                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="main-panel" id="main-panel">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-transparent  bg-primary  navbar-absolute">
                <div class="container-fluid">
                    <div class="navbar-wrapper">
                        <div class="navbar-toggle">
                            <button type="button" class="navbar-toggler">
                                <span class="navbar-toggler-bar bar1"></span>
                                <span class="navbar-toggler-bar bar2"></span>
                                <span class="navbar-toggler-bar bar3"></span>
                            </button>
                        </div>
                        {{-- <a class="navbar-brand" href="#pablo">@yield('judulpage')</a> --}}
                    </div>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
                        aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
                        <span></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <!-- Left Side Of Navbar -->
                        <ul class="navbar-nav mr-auto">


                        </ul>

                        <!-- Right Side Of Navbar -->
                        <ul class="navbar-nav ml-auto">
                            <!-- Authentication Links -->
                            @guest
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a class="nav-link"
                                            href="{{ route('register') }}">{{ __('Register') }}</a>
                                    </li>
                                @endif
                            @else
                                <li class="nav-item dropdown">
                                    <h6>
                                        <i class="far fa-user-circle"></i> {{ Auth::user()->name }}
                                    </h6>

                                    {{-- <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>
                                    </div> --}}
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </nav>
            <!-- End Navbar -->
            <div class="panel-header panel-header-sm">
            </div>
            <div class="content">
                @yield('content')
            </div>

            <footer class="footer">
                <div class=" container-fluid ">

                    <div class="copyright" id="copyright">
                        <script>
                            document.getElementById('copyright').appendChild(document.createTextNode(new Date()
                                .getFullYear()))
                        </script>
                        <span class="font-weight-bold"> , Designed by Kel. 2020.2.36A. IK3.</span>

                    </div>
                </div>
            </footer>
        </div>
    </div>



    <!--   Core JS Files   -->
    <script src="{{ asset('assets-dashboard/js/core/jquery.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
    <!--  Google Maps Plugin    -->
    <script src="{{ url('https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE') }}"></script>
    <!-- Chart JS -->
    <script src="{{ asset('assets-dashboard/js/plugins/chartjs.min.js') }}"></script>
    <!--  Notifications Plugin    -->
    <script src="{{ asset('assets-dashboard/js/plugins/bootstrap-notify.js') }}"></script>
    <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('assets-dashboard/js/now-ui-dashboard.min.js?v=1.5.0') }}" type="text/javascript"></script>
    <!-- Now Ui Dashboard DEMO methods, don't include it in your project! -->
    <script src="{{ asset('assets-dashboard/demo/demo.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/plugins/jasny-bootstrap.min.js') }}"></script>

    {{-- JS Sweetalert 2 --}}
    <script src="{{ asset('sweetalert2/sweetalert2.min.js') }}"></script>
    {{-- JS DataTables --}}
    <script src="{{ asset('DataTables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('DataTables/js/dataTables.bootstrap4.min.js') }}"></script>

    // Tanggal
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
    // Jam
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

    <script>
        $(document).ready(function() {
            // Javascript method's body can be found in assets/js/demos.js
            demo.initDashboardPageCharts();

        });
    </script>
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
