@extends('layouts.app')
@section('content_title', 'Kategori Dasar Hukum')
@section('title', 'Kelola Kategori - Sinuratanting')
@section('content')

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="fas fa-map-marker-alt"></i>
                Kategori Dasar Hukum
            </h5>

            <div class="ml-auto">
                <x-kategori-dasar-hukum.form-kategori-dasar-hukum :kategoris="$kategoris" />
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
                            <th>Parent ID</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($kategoris as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->parent_id ? $item->parent->nama_kategori : 'Tidak ada' }}</td>
                                <td>{{ $item->nama_kategori }}</td>
                                <td>
                                    <div class="d-flex align-items-center">

                                        <x-kategori-dasar-hukum.form-kategori-dasar-hukum :id="$item->id"
                                            :kategori="$item" :kategoris="$kategoris" />

                                        <a href="{{ route('dasar-hukum.kategori.destroy', $item->id) }}" data-confirm-delete="true" class="btn btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </a>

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
