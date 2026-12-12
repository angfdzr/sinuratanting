
@extends('layouts.app')

@section('content_title', 'Kelola Video')
@section('title', 'Kelola Video - Sinuratanting')

@push('css')
    <style>
        .video-dropzone {
            border: 2px dashed #ced4da;
            border-radius: 8px;
            background: #f8f9fa;
            min-height: 180px;
            padding: 25px;
            cursor: pointer;
        }

        .video-dropzone:hover {
            border-color: #007bff;
            background: #f1f7ff;
        }

        .video-dropzone .dz-message {
            margin: 1.5em 0;
        }

        .video-dropzone .dz-preview {
            margin: 10px;
        }

        .upload-progress {
            display: none;
        }
    </style>
@endpush

@section('content')

    <div class="card">

        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    <i class="fas fa-video mr-2"></i>
                    Kelola Video
                </h5>

                <div class="ml-auto">

                    @if (!$video)
                        <button type="button" class="btn btn-primary" id="btnTambah">
                            <i class="fas fa-plus"></i> Tambah Video
                        </button>
                    @else
                        <button type="button" class="btn btn-warning" id="btnEdit">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <form action="{{ route('videos.destroy') }}"
                            method="POST"
                            class="d-inline"
                            data-confirm-delete="true">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Hapus
                            </button>

                        </form>
                    @endif

                </div>

            </div>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Form upload --}}
            <form id="videoForm"
                action="{{ $video ? route('videos.update') : route('videos.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                @if ($video)
                    @method('PUT')
                @endif

                <div class="row">

                    {{-- Video Utama --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>Video Utama</label>

                            <div id="mainVideoDropzone" class="dropzone video-dropzone">

                                <div class="dz-message">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                    <h5>Upload Video Utama</h5>
                                    <span class="text-muted">
                                        Drag & drop video atau klik untuk memilih file
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        MP4, AVI, MOV. Maksimal 100 MB.
                                    </small>
                                </div>

                            </div>

                            @if ($video && $video->main_video)
                                <small class="text-muted d-block mt-2">
                                    Video saat ini:
                                    <a href="{{ asset('storage/' . $video->main_video) }}"
                                        target="_blank">
                                        Lihat Video Utama
                                    </a>
                                </small>
                            @endif

                        </div>

                    </div>

                    {{-- Video Kedua --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>Video Kedua</label>

                            <div id="secondVideoDropzone" class="dropzone video-dropzone">

                                <div class="dz-message">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                    <h5>Upload Video Kedua</h5>
                                    <span class="text-muted">
                                        Drag & drop video atau klik untuk memilih file
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        MP4, AVI, MOV. Maksimal 100 MB.
                                    </small>
                                </div>

                            </div>

                            @if ($video && $video->second_video)
                                <small class="text-muted d-block mt-2">
                                    Video saat ini:
                                    <a href="{{ asset('storage/' . $video->second_video) }}"
                                        target="_blank">
                                        Lihat Video Kedua
                                    </a>
                                </small>
                            @endif

                        </div>

                    </div>

                </div>

                {{-- Progress upload --}}
                <div class="upload-progress mt-4" id="uploadProgress">

                    <div class="d-flex justify-content-between mb-2">
                        <strong id="uploadStatus">Mengunggah video...</strong>
                        <span id="uploadPercentage">0%</span>
                    </div>

                    <div class="progress">
                        <div id="progressBar"
                            class="progress-bar progress-bar-striped progress-bar-animated"
                            role="progressbar"
                            style="width: 0%">
                        </div>
                    </div>

                    <small class="text-muted mt-2 d-block" id="uploadInfo">
                        Mohon tunggu hingga proses upload selesai.
                    </small>

                </div>

                {{-- Form Actions --}}
                <div id="formActions" class="text-right mt-4 d-none">

                    <button type="button" class="btn btn-secondary" id="btnBatal">
                        <i class="fas fa-times"></i> Batal
                    </button>

                    <button type="submit" class="btn btn-success" id="btnSimpan">
                        <i class="fas fa-save"></i> Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection

@push('script')

    <script>
        Dropzone.autoDiscover = false;

        $(function() {

            const hasVideo = @json((bool) $video);

            const form = document.getElementById('videoForm');
            const btnTambah = $('#btnTambah');
            const btnEdit = $('#btnEdit');
            const btnBatal = $('#btnBatal');
            const btnSimpan = $('#btnSimpan');
            const formActions = $('#formActions');

            let editMode = false;
            let isUploading = false;

            // Konfigurasi Dropzone
            const dropzoneConfig = {
                url: '#',
                autoProcessQueue: false,
                uploadMultiple: false,
                maxFiles: 1,
                maxFilesize: 100,
                acceptedFiles: '.mp4,.avi,.mov',
                addRemoveLinks: true,
                clickable: true,
                createImageThumbnails: false,
                dictDefaultMessage: '',
                dictRemoveFile: 'Hapus file',
                dictMaxFilesExceeded: 'Maksimal satu file.',
                dictInvalidFileType: 'Format file harus MP4, AVI, atau MOV.',
                dictFileTooBig: 'Ukuran file melebihi 100 MB.',
                previewsContainer: null,
                init: function() {
                    this.on('addedfile', function(file) {
                        if (!editMode) {
                            this.removeFile(file);
                            return;
                        }

                        if (this.files.length > 1) {
                            this.removeFile(this.files[0]);
                        }
                    });
                }
            };

            // Dropzone Video Utama
            const mainDropzone = new Dropzone(
                '#mainVideoDropzone',
                dropzoneConfig
            );

            // Dropzone Video Kedua
            const secondDropzone = new Dropzone(
                '#secondVideoDropzone',
                dropzoneConfig
            );

            // Aktif/nonaktifkan upload
            function toggleForm(status) {

                editMode = status;

                if (status) {
                    mainDropzone.enable();
                    secondDropzone.enable();

                    formActions.removeClass('d-none');

                    btnTambah.hide();
                    btnEdit.hide();

                } else {
                    mainDropzone.disable();
                    secondDropzone.disable();

                    mainDropzone.removeAllFiles(true);
                    secondDropzone.removeAllFiles(true);

                    formActions.addClass('d-none');

                    btnTambah.show();
                    btnEdit.show();

                    $('#uploadProgress').hide();
                }
            }

            // Kondisi awal
            if (hasVideo) {
                toggleForm(false);
            } else {
                toggleForm(true);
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
                if (isUploading) return;

                if (hasVideo) {
                    toggleForm(false);
                } else {
                    window.location.reload();
                }
            });

            // Proses submit
            form.addEventListener('submit', function(e) {

                e.preventDefault();

                if (isUploading) return;

                const mainFile = mainDropzone.files[0];
                const secondFile = secondDropzone.files[0];

                // Validasi ketika tambah data
                if (!hasVideo && (!mainFile || !secondFile)) {
                    alert('Silakan pilih Video Utama dan Video Kedua terlebih dahulu.');
                    return;
                }

                // Tidak ada file baru ketika edit
                if (hasVideo && !mainFile && !secondFile) {
                    alert('Pilih minimal satu video yang ingin diperbarui.');
                    return;
                }

                const formData = new FormData(form);

                // Tambahkan file dari Dropzone
                if (mainFile) {
                    formData.set('main_video', mainFile);
                }

                if (secondFile) {
                    formData.set('second_video', secondFile);
                }

                isUploading = true;

                btnSimpan.prop('disabled', true);
                btnBatal.prop('disabled', true);

                $('#uploadProgress').show();
                $('#uploadStatus').text('Mengunggah video...');
                $('#uploadPercentage').text('0%');
                $('#progressBar').css('width', '0%');

                const xhr = new XMLHttpRequest();

                xhr.open('POST', form.action, true);

                // Progress upload dari browser ke server
                xhr.upload.addEventListener('progress', function(event) {

                    if (event.lengthComputable) {

                        const percentage = Math.round(
                            (event.loaded / event.total) * 100
                        );

                        $('#uploadPercentage').text(percentage + '%');

                        $('#progressBar').css(
                            'width',
                            percentage + '%'
                        );

                        if (percentage >= 100) {
                            $('#uploadStatus').text('Memproses video di server...');
                            $('#progressBar')
                                .removeClass('progress-bar-animated')
                                .addClass('bg-success');
                        }

                    }

                });

                xhr.onload = function() {

                    isUploading = false;

                    btnSimpan.prop('disabled', false);
                    btnBatal.prop('disabled', false);

                    if (xhr.status >= 200 && xhr.status < 300) {

                        $('#uploadStatus').text('Upload berhasil!');
                        $('#uploadPercentage').text('100%');
                        $('#progressBar').css('width', '100%');

                        window.location.href = xhr.responseURL || window.location.href;

                    } else if (xhr.status === 422) {

                        $('#uploadStatus').text('Validasi gagal.');
                        $('#progressBar')
                            .removeClass('bg-success')
                            .addClass('bg-danger');

                        alert('Data tidak valid. Silakan periksa format dan ukuran video.');

                    } else {

                        $('#uploadStatus').text('Upload gagal.');
                        $('#progressBar')
                            .removeClass('bg-success')
                            .addClass('bg-danger');

                        alert('Terjadi kesalahan saat mengunggah video. HTTP ' + xhr.status);

                    }

                };

                xhr.onerror = function() {

                    isUploading = false;

                    btnSimpan.prop('disabled', false);
                    btnBatal.prop('disabled', false);

                    $('#uploadStatus').text('Koneksi upload terputus.');

                    alert('Koneksi bermasalah. Silakan coba kembali.');

                };

                xhr.send(formData);

            });

        });
    </script>

@endpush
