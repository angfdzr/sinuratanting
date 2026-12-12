
@props([
    'id' => null,
    'kategori' => null,
    'kategoris' => collect(),
])

@php
    $isEdit = !is_null($id);
    $formId = 'formKategoriDasarHukum' . ($id ?? 'new');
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
            <i class="fas fa-plus"></i> Tambah Kategori
        @endif
    </button>

    {{-- Modal --}}
    <div class="modal fade" id="{{ $formId }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <form
                    action="{{ $isEdit
                        ? route('dasar-hukum.kategori.update', $id)
                        : route('dasar-hukum.kategori.store') }}"
                    method="POST">

                    @csrf

                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="modal-header">
                        <h4 class="modal-title">
                            {{ $isEdit ? 'Edit Kategori' : 'Tambah Kategori' }}
                        </h4>

                        <button type="button" class="close"
                            data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        {{-- Parent ID --}}
                        <div class="form-group">
                            <label for="parent_id_{{ $formId }}">
                                Kategori Induk
                            </label>

                            <select
                                name="parent_id"
                                id="parent_id_{{ $formId }}"
                                class="form-control">

                                <option value="">-- Kategori Utama --</option>

                                @foreach ($kategoris as $item)
                                    @if (!$isEdit || $item->id != $id)
                                        <option
                                            value="{{ $item->id }}"
                                            @selected(
                                                old(
                                                    'parent_id',
                                                    $kategori->parent_id ?? ''
                                                ) == $item->id
                                            )>
                                            {{ $item->nama_kategori }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>

                            <small class="text-muted">
                                Kosongkan jika kategori merupakan kategori utama.
                            </small>
                        </div>

                        {{-- Nama Kategori --}}
                        <div class="form-group">
                            <label for="nama_kategori_{{ $formId }}">
                                Nama Kategori
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nama_kategori_{{ $formId }}"
                                name="nama_kategori"
                                value="{{ old(
                                    'nama_kategori',
                                    $kategori->nama_kategori ?? ''
                                ) }}"
                                placeholder="Masukkan nama kategori"
                                required>
                        </div>

                    </div>

                    <div class="modal-footer justify-content-between">

                        <button type="button" class="btn btn-default"
                            data-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-primary">Simpan
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
