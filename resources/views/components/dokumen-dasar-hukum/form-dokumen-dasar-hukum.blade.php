
@props([
    'id' => null,
    'dokumen' => null,
    'kategoris' => collect(),
])

@php
    $isEdit = !is_null($id);
    $formId = 'formDokumenDasarHukum' . ($id ?? 'new');
@endphp

<div>

    {{-- Tombol Tambah / Edit --}}
    <button type="button"
        class="btn {{ $isEdit ? 'btn-warning' : 'btn-primary' }}"
        data-toggle="modal"
        data-target="#{{ $formId }}">

        @if ($isEdit)
            <i class="fas fa-edit"></i>
        @else
            <i class="fas fa-plus"></i> Tambah Dokumen
        @endif

    </button>

    {{-- Modal --}}
    <div class="modal fade" id="{{ $formId }}" tabindex="-1">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <form
                    action="{{ $isEdit
                        ? route('dasar-hukum.dokumen.update', $id)
                        : route('dasar-hukum.dokumen.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="modal-header">

                        <h4 class="modal-title">
                            {{ $isEdit ? 'Edit Dokumen' : 'Tambah Dokumen' }}
                        </h4>

                        <button type="button" class="close"
                            data-dismiss="modal">
                            <span>&times;</span>
                        </button>

                    </div>

                    <div class="modal-body">

                        {{-- Kategori --}}
                        <div class="form-group">

                            <label for="kategori_id_{{ $formId }}">
                                Kategori Dasar Hukum
                            </label>

                            <select
                                name="kategori_id"
                                id="kategori_id_{{ $formId }}"
                                class="form-control"
                                required>

                                <option value="">-- Pilih Kategori --</option>

                                @foreach ($kategoris as $item)

                                    <option
                                        value="{{ $item->id }}"
                                        @selected(
                                            old(
                                                'kategori_id',
                                                $dokumen->kategori_id ?? ''
                                            ) == $item->id
                                        )>

                                        {{ $item->nama_kategori }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Judul --}}
                        <div class="form-group">

                            <label for="judul_{{ $formId }}">
                                Judul Dokumen
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="judul_{{ $formId }}"
                                name="judul"
                                value="{{ old('judul', $dokumen->judul ?? '') }}"
                                placeholder="Masukkan judul dokumen"
                                required>

                        </div>

                        {{-- Nomor Dokumen --}}
                        <div class="form-group">

                            <label for="nomor_dokumen_{{ $formId }}">
                                Nomor Dokumen
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nomor_dokumen_{{ $formId }}"
                                name="nomor_dokumen"
                                value="{{ old('nomor_dokumen', $dokumen->nomor_dokumen ?? '') }}"
                                placeholder="Contoh: Nomor 17 Tahun 2008">

                        </div>

                        {{-- Tahun dan Penerbit --}}
                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="tahun_{{ $formId }}">
                                        Tahun
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        id="tahun_{{ $formId }}"
                                        name="tahun"
                                        value="{{ old('tahun', $dokumen->tahun ?? '') }}"
                                        placeholder="Contoh: 2024"
                                        min="1900"
                                        max="2100">

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="penerbit_{{ $formId }}">
                                        Penerbit
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="penerbit_{{ $formId }}"
                                        name="penerbit"
                                        value="{{ old('penerbit', $dokumen->penerbit ?? '') }}"
                                        placeholder="Nama instansi penerbit">

                                </div>

                            </div>

                        </div>

                        {{-- Deskripsi --}}
                        <div class="form-group">

                            <label for="deskripsi_{{ $formId }}">
                                Deskripsi
                            </label>

                            <textarea
                                class="form-control"
                                id="deskripsi_{{ $formId }}"
                                name="deskripsi"
                                rows="3"
                                placeholder="Masukkan deskripsi dokumen">{{ old('deskripsi', $dokumen->deskripsi ?? '') }}</textarea>

                        </div>

                        {{-- File Dokumen --}}
                        <div class="form-group">

                            <label for="file_{{ $formId }}">
                                File Dokumen
                            </label>

                            <input
                                type="file"
                                class="form-control"
                                id="file_{{ $formId }}"
                                name="file"
                                accept=".pdf,.doc,.docx">

                            <small class="text-muted">
                                Format PDF, DOC, DOCX. Maksimal 10 MB.
                                {{ $isEdit ? 'Kosongkan jika tidak ingin mengganti file.' : '' }}
                            </small>

                            @if ($isEdit && $dokumen->file)

                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $dokumen->file) }}"
                                        target="_blank">
                                        <i class="fas fa-file-alt"></i>
                                        Lihat file saat ini
                                    </a>
                                </div>

                            @endif

                        </div>

                        {{-- Link Eksternal --}}
                        <div class="form-group">

                            <label for="link_eksternal_{{ $formId }}">
                                Link Eksternal
                            </label>

                            <input
                                type="url"
                                class="form-control"
                                id="link_eksternal_{{ $formId }}"
                                name="link_eksternal"
                                value="{{ old('link_eksternal', $dokumen->link_eksternal ?? '') }}"
                                placeholder="https://contoh.com/dokumen.pdf">

                        </div>

                        {{-- Urutan --}}
                        <div class="form-group">

                            <label for="urutan_{{ $formId }}">
                                Urutan Tampilan
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="urutan_{{ $formId }}"
                                name="urutan"
                                value="{{ old('urutan', $dokumen->urutan ?? 0) }}"
                                min="0">

                        </div>

                        <small class="text-muted">
                            Isi file dokumen atau link eksternal. Minimal salah satunya harus tersedia.
                        </small>

                    </div>

                    <div class="modal-footer justify-content-between">

                        <button type="button" class="btn btn-default"
                            data-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
