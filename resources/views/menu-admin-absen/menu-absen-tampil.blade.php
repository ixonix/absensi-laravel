@extends('layouts.app-dashboard')
@section('absen', 'active')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Absensi Guru Masuk & Pulang</h4>
                    </div>
                    <div class="card-body">

                        <div class="toolbar">
                            <!--        Here you can write extra buttons/actions for the toolbar              -->
                        </div>
                        <table id="table" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr style="font-size: 14px">
                                    {{-- <th>No</th> --}}
                                    <th>Nama Guru</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Pulang</th>
                                    <th>Status</th>
                                    {{-- <th>Action</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dtabsensi as $item)
                                    <tr>
                                        {{-- <td>{{ $item->id }}</td> --}}
                                        <td>
                                            {{ $item->nama }}
                                        </td>
                                        <td>{{ date('j - F - Y', strtotime($item->tglmasuk)) }}</td>
                                        <td>{{ $item->jammasuk }}</td>
                                        <td>{{ $item->jampulang }}</td>
                                        <td>{{ $item->status_absen }}</td>
                                        {{-- <td>
                                        <a href="{{ route('absensi.edit', $item->id) }}" rel="tooltip"
                                            title="View Profile" class="btn btn-info btn-link btn-xs">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td> --}}
                                    </tr>
                                @endforeach

                            </tbody>
                            <tfoot>
                                <tr>
                                    {{-- <th>No</th> --}}
                                    <th>Nama Guru</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Pulang</th>
                                    <th>Status</th>
                                    {{-- <th>Action</th> --}}
                                </tr>
                            </tfoot>
                        </table>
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
        $('#table').DataTable();
    </script>
@endsection
