<div class="cetak">
    <div style="font-family: calibri;">
        <p style="text-align: center; font-size: 14px; font-weight: bold; "> Laporan Izin <br> Guru Dan Staf</p>
        <div style="border: solid thin black; padding: 20px 5px;">
            <table id="table" border="1" cellpadding="0" cellspacing="0"
                style="width: 100%; border-collapse: collapse;">
                <thead style="height: 30px;background-color: rgb(179, 172, 172)">
                    <tr style="text-align: center;">
                        <th>No</th>
                        <th>Kode Guru</th>
                        <th>Nama Guru</th>
                        <th>Tanggal Izin</th>
                        <th>Tanggal Kembali</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @foreach ($cetaklaporan as $item)
                        <tr>
                            <td style="padding: 5px; text-align: center;">
                                @php
                                    echo $no++;
                                @endphp
                            </td>
                            <td style="padding: 5px">{{ $item->kodeguru }}</td>
                            <td style="padding: 5px">{{ $item->nama }}</td>
                            <td style="padding: 5px">{{ date('j - F - Y', strtotime($item->tglizin)) }}</td>
                            <td style="padding: 5px">{{ date('j - F - Y', strtotime($item->tglkembali)) }}</td>
                            <td style="padding: 5px">{{ $item->keterangan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
