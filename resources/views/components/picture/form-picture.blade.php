
@props([
    'id' => null,
    'pictures' => null,
])

<div>
    {{-- Tombol Tambah / Edit --}}
    <button type="button"
        class="btn {{ $id ? 'btn-warning' : 'btn-primary' }}"
        data-toggle="modal"
        data-target="#formPicture{{ $id ?? '' }}">

        @if ($id)
            <i class="fas fa-edit"></i>
        @else
            <i class="fas fa-plus"></i> Tambah Gambar
        @endif
    </button>

    {{-- Modal Form --}}
    <div class="modal fade" id="formPicture{{ $id ?? '' }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <form
                    action="{{ $id
                        ? route('pictures.update', $id)
                        : route('pictures.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    @if ($id)
                        @method('PUT')
                    @endif

                    <div class="modal-header">
                        <h4 class="modal-file_name">
                            {{ $id ? 'Edit Gambar' : 'Tambah Gambar' }}
                        </h4>

                        <button type="button" class="close"
                            data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        {{-- Judul --}}
                        <div class="form-group">
                            <label for="file_name{{ $id ?? 'new' }}">Judul</label>

                            <input
                                type="text"
                                class="form-control"
                                id="file_name{{ $id ?? 'new' }}"
                                name="file_name"
                                value="{{ old('file_name', $pictures->file_name ?? '') }}"
                                required>
                        </div>

                        {{-- Gambar --}}
                        <div class="form-group">
                            <label for="file{{ $id ?? 'new' }}">Gambar</label>

                            <input
                                type="file"
                                class="form-control-file"
                                id="file{{ $id ?? 'new' }}"
                                name="file"
                                accept="image/jpeg,image/png,image/webp"
                                {{ $id ? '' : 'required' }}>

                            @if ($id && $pictures?->file)
                                <div class="mt-2">
                                    <p class="mb-1">Gambar saat ini:</p>

                                    <img
                                        src="{{ asset('storage/' . $pictures->file) }}"
                                        alt="{{ $pictures->file_name }}"
                                        class="img-thumbnail"
                                        style="max-width: 200px;">
                                </div>
                            @endif
                        </div>

                        {{-- Apakah diletakkan header --}}
                        <div class="form-group">
                            <label for="is_header{{ $id ?? 'new' }}">Apakah diletakkan di header?</label>

                            <select
                                class="form-control"
                                id="is_header{{ $id ?? 'new' }}"
                                name="is_header"
                                required>
                                <option value="0" {{ old('is_header', $pictures->is_header ?? '') == 0 ? 'selected' : '' }}>Tidak</option>
                                <option value="1" {{ old('is_header', $pictures->is_header ?? '') == 1 ? 'selected' : '' }}>Ya</option>
                            </select>
                        </div>

                        {{-- Urutan --}}
                        <div class="form-group">
                            <label for="order{{ $id ?? 'new' }}">Urutan</label>

                            <input
                                type="number"
                                class="form-control"
                                id="order{{ $id ?? 'new' }}"
                                name="order"
                                value="{{ old('order', $pictures->order ?? 0) }}"
                                min="0"
                                required>
                        </div>

                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default"
                            data-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
