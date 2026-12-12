@extends('layouts.app')
@section('content_title', 'Kelola SOP')
@section('title', 'Kelola SOP - Sinuratanting')
@section('content')

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="fas fa-map-marker-alt"></i>
                Kelola SOP
            </h5>

            <div class="ml-auto">
                <x-sop.form-sop />
            </div>

        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger d-flex flex-column">
                    @foreach ($errors->all() as $error)
                        <small class="text-white my-2">{{ $error }}</small>
                    @endforeach
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover w-100" id="table2">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama File</th>
                            <th>File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($sop as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->file_name }}</td>
                                <td>
                                    @if ($item->file)
                                        <a href="{{ asset('storage/' . $item->file) }}" target="_blank"
                                            class="btn btn-info btn-sm mb-1">
                                            <i class="fas fa-file-download"></i>
                                            Lihat File
                                        </a>
                                    @else
                                        Tidak ada file
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <x-sop.form-sop :id="$item->id" :sop="$item" />
                                        <a href="{{ route('pelayanan.sop.destroy', $item->id) }}" data-confirm-delete="true"
                                            class="btn btn-danger"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>

    </div>

@endsection
