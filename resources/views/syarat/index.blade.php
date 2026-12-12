@extends('layouts.app')
@section('content_title', 'Kelola Syarat Layanan')
@section('title', 'Kelola Syarat Layanan - Sinuratanting')
@section('content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    <i class="fas fa-book mr-2"></i>
                    Kelola Syarat Layanan
                </h5>

                <div class="ml-auto">
                    @if (!$syarat)
                        <button type="button" class="btn btn-primary" id="btnTambah">
                            <i class="fas fa-plus"></i> Tambah Syarat Layanan
                        </button>
                    @else
                        <button type="button" class="btn btn-warning" id="btnEdit">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <form action="{{ route('publikasi.syarat-layanan.destroy') }}" method="POST" class="d-inline">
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
            <form action="{{ $syarat ? route('publikasi.syarat-layanan.update') : route('publikasi.syarat-layanan.store') }}"
                method="post">
                @csrf
                @if ($syarat)
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label for="content" class="form-label">Syarat Layanan</label>
                    <textarea name="content" id="summernote" cols="30" rows="10">{{ old('content', $syarat->content ?? '') }}</textarea>
                </div>
                <hr>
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
                const summernote = $('#summernote');

                // Kondisi awal: Summernote tidak bisa diedit
                summernote.summernote('disable');
                summernote.prop('disabled', true);

                function toggleForm(editMode) {

                    if (editMode) {
                        // Aktifkan Summernote
                        summernote.prop('disabled', false);
                        summernote.summernote('enable');

                        // Tampilkan tombol Simpan dan Batal
                        formActions.removeClass('d-none');

                        // Sembunyikan tombol Tambah / Edit
                        btnTambah.hide();
                        btnEdit.hide();

                    } else {
                        // Nonaktifkan Summernote
                        summernote.summernote('disable');
                        summernote.prop('disabled', true);

                        // Sembunyikan tombol Simpan dan Batal
                        formActions.addClass('d-none');

                        // Tampilkan kembali tombol Tambah / Edit
                        btnTambah.show();
                        btnEdit.show();
                    }
                }

                // Tombol Tambah
                btnTambah.on('click', function() {
                    toggleForm(true);
                });

                // Tombol Edit
                btnEdit.on('click', function() {
                    toggleForm(true);
                });

                // Tombol Batal
                btnBatal.on('click', function() {
                    toggleForm(false);
                });

                // Pastikan textarea aktif ketika form disubmit
                $('#summernote').closest('form').on('submit', function() {
                    summernote.prop('disabled', false);
                });
            });
        </script>
    @endpush
@endsection
