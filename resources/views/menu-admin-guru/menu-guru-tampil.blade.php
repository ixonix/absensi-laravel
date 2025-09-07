@extends('layouts.app-dashboard')
@section('guru', 'active')

@section('content')

    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style=" border-radius: 20px;   background-color: rgb(207, 207, 207)"">
                                                                        <div class="             card-header">
                    {{-- <h5>Dashboard</h5> --}}
                </div>
                <div class="card-body">
                    <h3 class="text-center font-weight-bold">
                        DATA GURU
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
                    <div class="card-header">

                        <div class="col-md-6">
                            <a style="background-color: rgb(255, 38, 0);margin-left: 50%"
                                class="btn btn-primary font-weight-bold btn-round  btn-block mb-1"
                                href="{{ route('guru.create') }}">
                                TAMBAH GURU
                            </a>
                            <a style="background-color: rgb(253, 81, 51);margin-left: 50%"
                                class="btn btn-primary font-weight-bold btn-round  btn-block mb-1"
                                href="{{ url('cetaksemua') }}">
                                CETAK SEMUA KARTU
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="toolbar">
                            <!--        Here you can write extra buttons/actions for the toolbar              -->
                        </div>
                        <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead class=" text-primary text-sm-center">
                                <tr style="font-size: 14px">
                                    <th class="text-center font-weight-bold">No</th>
                                    <th class="text-center font-weight-bold">Kode Guru</th>
                                    <th class="text-center font-weight-bold">Nama</th>
                                    <th class="text-center font-weight-bold">Email</th>
                                    <th class="text-center font-weight-bold">Alamat</th>
                                    <th class="text-center font-weight-bold">No. Hp</th>
                                    <th class="text-center font-weight-bold">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($dtguru as $item)
                                    <tr>
                                        <td class="text-center font-weight-bold">@php
                                            echo $no++;
                                        @endphp
                                        </td>
                                        <td class="text-center font-weight-bold">{{ $item->kodeguru }}</td>
                                        <td class="text-left font-weight-bold">{{ $item->nama }}</td>
                                        <td class="text-left font-weight-bold">{{ $item->email }}</td>
                                        <td class="text-center font-weight-bold">{{ $item->alamat }}</td>
                                        <td class="text-center font-weight-bold">{{ $item->nohp }}</td>

                                        <td class="font-weight-bold text-center">
                                            <a href="{{ route('guru.show', $item->id) }}" rel="tooltip" title="PRINT"
                                                class="btn btn-round btn-info btn-icon btn-sm like">
                                                <i class="fas fa-print"></i>
                                            </a>

                                            <a href="{{ route('guru.edit', $item->id) }}" rel="tooltip" title="EDIT"
                                                class="btn btn-round btn-success btn-icon btn-sm edit mt-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ url('hapusguru', $item->id) }}" rel="tooltip" title="HAPUS"
                                                class="btn btn-round btn-info btn-icon btn-sm btn-danger delete mt-1">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="text-center font-weight-bold">No</th>
                                    <th class="text-center font-weight-bold">Kode Guru</th>
                                    <th class="text-center font-weight-bold">Nama</th>
                                    <th class="text-center font-weight-bold">Email</th>
                                    <th class="text-center font-weight-bold">Alamat</th>
                                    <th class="text-center font-weight-bold">No. Hp</th>
                                    <th class="text-center font-weight-bold">Action</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div><!-- end content-->
                </div><!--  end card  -->
            </div> <!-- end col-md-12 -->
        </div> <!-- end row -->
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
