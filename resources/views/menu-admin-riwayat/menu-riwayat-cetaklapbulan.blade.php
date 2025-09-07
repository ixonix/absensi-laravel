<div class="cetak">
    <div style="font-family: calibri;">
        <p style="text-align: center; font-size: 14px; font-weight: bold; "> Laporan Absensi <br> Guru Dan Staf</p>
        <div style="border: solid thin black; padding: 20px 5px;">
            {{-- @foreach ($cetakperbulan as $item) --}}
            {{-- @php
                    $id = DB::table('riwayat')
                        ->select('guru_id')
                        // ->where('guru_id', '=', $item->id)
                        ->get();
                    
                @endphp
                @if ($item->id != null) --}}
            <table id="table" border="1" cellpadding="0" cellspacing="0"
                style="width: 100%; border-collapse: collapse;">
                <thead style="height: 30px;background-color: rgb(179, 172, 172)">
                    <tr style="text-align: center;">
                        <th>No</th>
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
                    @php
                        $no = 1;
                    @endphp
                    @foreach ($cetakperbulan as $item)
                        <tr>
                            <td style="padding: 5px; text-align: center;">
                                @php
                                    echo $no++;
                                @endphp
                            </td>
                            <td style="padding: 5px;text-align: center;">{{ $item->kodeguru }}</td>
                            <td style="padding: 5px">{{ $item->nama }}</td>
                            <td style="text-align: center;">
                                {{ date('j - F - Y', strtotime($item->tglabsen)) }}</td>
                            <td style="text-align: center;">
                                {{ $item->jammasuk }}
                            </td>
                            <td style="text-align: center;">
                                {{ $item->jampulang }}
                            <td style="text-align: center;">
                                {{ $item->status_riwayat }}
                            </td>
                            <td style="text-align: center;">{{ $item->status_pulang }}</td>
                            <td>{{ $item->keterangan }}</td>
                        </tr>



                    @endforeach
                </tbody>
            </table>
            {{-- <p>Total</p> --}}
            {{-- @endif --}}

            {{-- @endforeach --}}
            {{-- <div>
                @php
                    $id = DB::table('riwayat')
                        ->where('guru_id', '=', $item->id)
                        ->get();
                    if ($id == null) {
                        echo 'total';
                    }
                @endphp
            </div> --}}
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
