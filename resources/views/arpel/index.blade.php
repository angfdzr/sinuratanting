@extends('layouts.app')

@section('content_title', 'Kelola Area Pelayanan')
@section('title', 'Area Pelayanan - Sinuratanting')

@section('content')

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="fas fa-map-marker-alt"></i>
                Area Pelayanan
            </h5>

            <div class="ml-auto">
                <x-arpel.form-arpel />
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
                            <th>Judul</th>
                            <th>Gambar</th>
                            <th>Urutan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($arpels as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->title }}</td>
                                <td>
                                    @if ($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                                            class="img-thumbnail" style="max-width: 100px;">
                                    @else
                                        Tidak ada gambar
                                    @endif
                                </td>
                                <td>{{ $item->order }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <x-arpel.form-arpel :id="$item->id"
                                        :arpel="$item" />
                                        <a href="{{ route('publikasi.arpels.destroy', $item->id) }}"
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
