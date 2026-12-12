@extends('layouts.app')
@section('content_title', 'Kelola Sosial Media')
@section('title', 'Kelola Sosial Media - Sinuratanting')
@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-share-alt mr-2"></i>
                Daftar Sosial Media
            </h5>

            <div class="ml-auto">
                <x-sosmed.form-sosmed />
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
                            <th>Nama</th>
                            <th>Icon</th>
                            <th>Link</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sosmeds as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->name }}</td>
                                <td><i class="{{ $item->icon }}"></i></td>
                                <td>{{ $item->link }}</td>
                                <td><span>{{ $item->is_active ? 'Aktif' : 'Tidak Aktif' }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <x-sosmed.form-sosmed :id="$item->id" />
                                        <a href="{{ route('sosmeds.destroy', $item->id) }}
                                            "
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
