@extends('layouts.app')
@section('content_title', 'Kelola Layanan PNBP')
@section('title', 'Kelola PNBP - Sinuratanting')
@section('content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    <i class="fas fa-book mr-2"></i>
                    Kelola Layanan PNBP
                </h5>

                <div class="ml-auto">
                    @if (!$pnbp)
                        <button type="button" class="btn btn-primary" id="btnTambah">
                            <i class="fas fa-plus"></i> Tambah Layanan PNBP
                        </button>
                    @else
                        <button type="button" class="btn btn-warning" id="btnEdit">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <form action="{{ route('pelayanan.pnbp.destroy') }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger" data-confirm-delete="true">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    @endif
                </div>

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
            <form action="{{ $pnbp ? route('pelayanan.pnbp.update') : route('pelayanan.pnbp.store') }}"
                enctype="multipart/form-data" method="post">
                @csrf
                @if ($pnbp)
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label for="content" class="form-label">Layanan PNBP</label>
                    <textarea class="contact-input" name="content" id="summernote" cols="30" rows="10">{{ old('content', $pnbp->content ?? '') }}</textarea>
                </div>
                <hr>
                <div class="mb-3">
                    <label for="image" class="form-label">Gambar</label>
                    <input type="file" name="image" id="image" class="form-control contact-input" accept="image/*"
                        disabled>
                    @if ($pnbp && $pnbp->image)
                        <div class="mt-3">
                            <label for="image" class="form-label">Gambar Saat Ini</label>
                            <img src="{{ asset('storage/' . $pnbp->image) }}" alt="Gambar PNBP" class="img-fluid"
                                style="max-width: 300px;" {{ old('image', $pnbp->image ?? 'No Image') }}>
                        </div>
                    @endif
                </div>
                <hr>
                <div class="mb-3">
                    <label for="file" class="form-label">File</label>
                    <input type="file" name="file" id="file" class="form-control contact-input"
                        accept=".pdf,.doc,.docx,.xls,.xlsx" disabled>
                    @if ($pnbp && $pnbp->file)
                        <div class="mt-3">
                            <a href="{{ asset('storage/' . $pnbp->file) }}"
                                target="_blank">{{ old('file', $pnbp->file ?? 'No File') }}</a>
                        </div>
                    @endif
                </div>
                <hr>
                <div class="mb-3">
                    <label for="file_name" class="form-label">Nama File</label>
                    <input type="text" name="file_name" id="file_name" class="form-control contact-input"
                        value="{{ old('file_name', $pnbp->file_name ?? '') }}" disabled>
                </div>
                <div id="formActions" class="text-right d-none">
                    <button type="button" class="btn btn-secondary" id="btnBatal"><i class="fas fa-times"></i>
                        Batal</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @push('script')
        <script>
            $(function() {
                const btnTambah = $('#btnTambah');
                const btnEdit = $('#btnEdit');
                const btnBatal = $('#btnBatal');
                const formActions = $('#formActions');

                // Semua input yang dikontrol menggunakan class contact-input
                const contactInputs = $('.contact-input');

                // Kondisi awal: semua input nonaktif
                contactInputs.each(function() {
                    if ($(this).attr('id') === 'summernote') {
                        $(this).summernote('disable');
                    } else {
                        $(this).prop('disabled', true);
                    }
                });

                function toggleForm(editMode) {

                    // Aktifkan / nonaktifkan seluruh input
                    contactInputs.each(function() {
                        const input = $(this);

                        if (input.attr('id') === 'summernote') {
                            if (editMode) {
                                input.summernote('enable');
                            } else {
                                input.summernote('disable');
                            }
                        } else {
                            input.prop('disabled', !editMode);
                        }
                    });

                    if (editMode) {
                        formActions.removeClass('d-none');
                        btnTambah.hide();
                        btnEdit.hide();
                    } else {
                        formActions.addClass('d-none');
                        btnTambah.show();
                        btnEdit.show();
                    }
                }

                // Tambah
                btnTambah.on('click', function() {
                    toggleForm(true);
                });

                // Edit
                btnEdit.on('click', function() {
                    toggleForm(true);
                });

                // Batal
                btnBatal.on('click', function() {
                    toggleForm(false);
                });

                // Aktifkan kembali sebelum submit
                $('form').on('submit', function() {
                    contactInputs.prop('disabled', false);
                });
            });
        </script>
    @endpush
@endsection
