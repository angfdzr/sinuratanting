@extends('layouts.app')
@section('content_title', 'Kelola Gambar')
@section('title', 'Kelola Gambar - Sinuratanting')
@section('content')

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="fas fa-map-marker-alt"></i>
                Area Pelayanan
            </h5>

            <div class="ml-auto">
                <x-picture.form-picture />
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
                            <th>Nama Gambar</th>
                            <th>Gambar</th>
                            <th>Header</th>
                            <th>Urutan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($pictures as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->file_name }}</td>
                                <td>
                                    @if ($item->file)
                                        <img src="{{ asset('storage/' . $item->file) }}" alt="{{ $item->file_name }}"
                                            class="img-thumbnail" style="max-width: 100px;">
                                    @else
                                        Tidak ada gambar
                                    @endif
                                </td>
                                <td>{{ $item->is_header ? 'Ya' : 'Tidak' }}</td>
                                <td>{{ $item->order }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <x-picture.form-picture :id="$item->id"
                                        :pictures="$item" />
                                        <a href="{{ route('pictures.destroy', $item->id) }}"
                                            data-confirm-delete="true" class="btn btn-danger"><i
                                                class="fas fa-trash"></i></a>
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