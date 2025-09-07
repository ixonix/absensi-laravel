<div class="cetak">
    <div style="font-family: calibri;">
        <p style="text-align: center; font-size: 14px; font-weight: bold; "> Laporan Absensi <br> Guru Dan Staf</p>
        <div style="border: solid thin black; padding: 20px 5px;">
            <table id="table" border="1" cellpadding="0" cellspacing="0"
                style="width: 100%; border-collapse: collapse;">
                <thead style="height: 30px;background-color: rgb(179, 172, 172)">
                    <tr style="text-align: center;">
                        <th>Kode Guru</th>
                        <th>Nama Guru</th>
                        <th>Tanggal Absen</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status Absen</th>
                        <th>Status Pulang</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cetaklaporan as $item)
                        <tr>
                            <td style="padding: 5px">{{ $item->kodeguru }}</td>
                            <td style="padding: 5px">{{ $item->nama }}</td>
                            <td style="text-align: center;">
                                {{ date('j - F - Y', strtotime($item->tglabsen)) }}</td>
                            <td style="text-align: center;">
                                {{ $item->jammasuk }}
                                {{-- @php
                                    $masuk = DB::table('riwayat')
                                        ->where('guru_id', '=', $item->id)
                                        ->where('status_riwayat', '=', 'Masuk-Tepat')
                                        ->count();
                                    if ($masuk != '') {
                                        $masuk = 1;
                                    } else {
                                        $masuk = 0;
                                    }
                                    echo $masuk;
                                @endphp --}}
                            </td>
                            <td style="text-align: center;">
                                {{ $item->jampulang }}
                                {{-- @php
                                    $telat = DB::table('riwayat')
                                        ->where('guru_id', '=', $item->id)
                                        ->where('status_riwayat', '=', 'Masuk-Telat')
                                        ->select('status_riwayat')
                                        ->get();
                                    if ($telat == 'Masuk-Telat') {
                                        $telat = 1;
                                    } else {
                                        $telat = 0;
                                    }
                                    echo $telat;
                                @endphp --}}
                            </td>
                            {{-- <td style="text-align: center;">
                                @php
                                    $izin = DB::table('izin')
                                        ->where('guru_id', '=', $item->id)
                                        ->count();
                                    echo $izin;
                                @endphp
                            </td> --}}
                            <td style="text-align: center;">
                                {{ $item->status_riwayat }}
                                {{-- @php
                                    $pulang = DB::table('riwayat')
                                        ->where('guru_id', '=', $item->id)
                                        ->where('status_pulang', '=', 'PulangAwal')
                                        ->select('status_pulang')
                                        ->get();
                                    if ($pulang == 'Pulang') {
                                        $pulang = 0;
                                    } else {
                                        $pulang = 1;
                                    }
                                    echo $pulang;
                                @endphp --}}
                            </td>
                            <td>{{ $item->status_pulang }}</td>
                            <td>{{ $item->keterangan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <h4>Detail Absensi : </h4>
            {{-- <p style="margin-top: -20px">Masuk = <span id="hasilmasuk"></span></p>
            <p style="margin-top: -15px">Telat = <span id="hasiltelat"></span></p>
            {{-- <p style="margin-top: -15px">Izin = <span id="hasilizin"></span></p> --}}
            <p style="margin-top: -15px">Pulang Awal = <span id="hasilpulang"></span></p> --}}
            <div style="padding-top: 40px; padding-left: 85%;">
                <table>
                    <tbody>
                        <tr>
                            <td style="text-align: left;">
                                @php
                                    $tglskg = Carbon\Carbon::now()->format('d-M-Y');
                                @endphp
                                Malang, @php
                                    echo $tglskg;
                                @endphp <br>
                                Petugas <br>
                                <br> <br>
                                {{ Auth::user()->name }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    window.print();
</script>
{{-- <script>
    var table = document.getElementById("table"),
        sumHsl = 0;
    for (var m = 1; m < table.rows.length; m++) {
        sumHsl = sumHsl + parseInt(table.rows[m].cells[3].innerHTML);
    }
    document.getElementById("hasilmasuk").innerHTML = sumHsl;
</script>
<script>
    var table = document.getElementById("table"),
        sumHsl2 = 0;
    for (var t = 1; t < table.rows.length; t++) {
        sumHsl2 = sumHsl2 + parseInt(table.rows[t].cells[4].innerHTML);
    }
    document.getElementById("hasiltelat").innerHTML = sumHsl2;
</script> --}}
{{-- <script>
    var table = document.getElementById("table"),
        sumHsl3 = 0;
    for (var i = 1; i < table.rows.length; i++) {
        sumHsl3 = sumHsl3 + parseInt(table.rows[i].cells[5].innerHTML);
    }
    document.getElementById("hasilizin").innerHTML = sumHsl3;
</script> --}}
{{-- <script>
    var table = document.getElementById("table"),
        sumHsl4 = 0;
    for (var p = 1; p < table.rows.length; p++) {
        sumHsl4 = sumHsl4 + parseInt(table.rows[p].cells[5].innerHTML);
    }
    document.getElementById("hasilpulang").innerHTML = sumHsl4;
</script> --}}
