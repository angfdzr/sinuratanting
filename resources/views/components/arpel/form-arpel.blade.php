
@props([
    'id' => null,
    'arpel' => null,
])

<div>
    {{-- Tombol Tambah / Edit --}}
    <button type="button"
        class="btn {{ $id ? 'btn-warning' : 'btn-primary' }}"
        data-toggle="modal"
        data-target="#formArpel{{ $id ?? '' }}">

        @if ($id)
            <i class="fas fa-edit"></i>
        @else
            <i class="fas fa-plus"></i> Tambah Area Pelayanan
        @endif
    </button>

    {{-- Modal Form --}}
    <div class="modal fade" id="formArpel{{ $id ?? '' }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <form
                    action="{{ $id
                        ? route('publikasi.arpels.update', $id)
                        : route('publikasi.arpels.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    @if ($id)
                        @method('PUT')
                    @endif

                    <div class="modal-header">
                        <h4 class="modal-title">
                            {{ $id ? 'Edit Area Pelayanan' : 'Tambah Area Pelayanan' }}
                        </h4>

                        <button type="button" class="close"
                            data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        {{-- Judul --}}
                        <div class="form-group">
                            <label for="title{{ $id ?? 'new' }}">Judul</label>

                            <input
                                type="text"
                                class="form-control"
                                id="title{{ $id ?? 'new' }}"
                                name="title"
                                value="{{ old('title', $arpel->title ?? '') }}"
                                required>
                        </div>

                        {{-- Gambar --}}
                        <div class="form-group">
                            <label for="image{{ $id ?? 'new' }}">Gambar</label>

                            <input
                                type="file"
                                class="form-control-file"
                                id="image{{ $id ?? 'new' }}"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                {{ $id ? '' : 'required' }}>

                            @if ($id && $arpel?->image)
                                <div class="mt-2">
                                    <p class="mb-1">Gambar saat ini:</p>

                                    <img
                                        src="{{ asset('storage/' . $arpel->image) }}"
                                        alt="{{ $arpel->title }}"
                                        class="img-thumbnail"
                                        style="max-width: 200px;">
                                </div>
                            @endif
                        </div>

                        {{-- Urutan --}}
                        <div class="form-group">
                            <label for="order{{ $id ?? 'new' }}">Urutan</label>

                            <input
                                type="number"
                                class="form-control"
                                id="order{{ $id ?? 'new' }}"
                                name="order"
                                value="{{ old('order', $arpel->order ?? 0) }}"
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
