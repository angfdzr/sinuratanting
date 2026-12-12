
@extends('layouts.app')

@section('content_title', 'Dokumen Dasar Hukum')
@section('title', 'Kelola Dokumen - Sinuratanting')

@section('content')

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="fas fa-file-alt"></i>
                Dokumen Dasar Hukum
            </h5>

            <div class="ml-auto">
                <x-dokumen-dasar-hukum.form-dokumen-dasar-hukum
                    :kategoris="$kategoris" />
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
                            <th>Kategori</th>
                            <th>Judul Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Tahun</th>
                            <th>Penerbit</th>
                            <th>Dokumen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($dokumens as $index => $item)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $item->kategori->nama_kategori ?? 'Tidak ada kategori' }}
                                </td>

                                <td>{{ $item->judul }}</td>

                                <td>{{ $item->nomor_dokumen ?? '-' }}</td>

                                <td>{{ $item->tahun ?? '-' }}</td>

                                <td>{{ $item->penerbit ?? '-' }}</td>

                                <td>
                                    <div class="d-flex flex-column">

                                        @if ($item->file)
                                            <a href="{{ asset('storage/' . $item->file) }}"
                                                target="_blank"
                                                class="btn btn-info btn-sm mb-1">
                                                <i class="fas fa-file-download"></i>
                                                Lihat File
                                            </a>
                                        @endif

                                        @if ($item->link_eksternal)
                                            <a href="{{ $item->link_eksternal }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="btn btn-success btn-sm">
                                                <i class="fas fa-external-link-alt"></i>
                                                Link Eksternal
                                            </a>
                                        @endif

                                        @if (!$item->file && !$item->link_eksternal)
                                            -
                                        @endif

                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">

                                        <x-dokumen-dasar-hukum.form-dokumen-dasar-hukum
                                            :id="$item->id"
                                            :dokumen="$item"
                                            :kategoris="$kategoris" />

                                        <form action="{{ route('dasar-hukum.dokumen.destroy', $item->id) }}" method="post">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-danger" data-confirm-delete="true">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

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
