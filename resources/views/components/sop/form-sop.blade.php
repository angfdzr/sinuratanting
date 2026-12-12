
@props([
    'id' => null,
    'sop' => null,
])

<div>
    {{-- Tombol Tambah / Edit --}}
    <button type="button"
        class="btn {{ $id ? 'btn-warning' : 'btn-primary' }}"
        data-toggle="modal"
        data-target="#formSop{{ $id ?? '' }}">

        @if ($id)
            <i class="fas fa-edit"></i>
        @else
            <i class="fas fa-plus"></i> Tambah SOP
        @endif
    </button>

    {{-- Modal Form --}}
    <div class="modal fade" id="formSop{{ $id ?? '' }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <form
                    action="{{ $id
                        ? route('pelayanan.sop.update', $id)
                        : route('pelayanan.sop.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    @if ($id)
                        @method('PUT')
                    @endif

                    <div class="modal-header">
                        <h4 class="modal-file_name">
                            {{ $id ? 'Edit SOP' : 'Tambah SOP' }}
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
                                value="{{ old('file_name', $sop->file_name ?? '') }}"
                                required>
                        </div>

                        {{-- File --}}
                        <div class="form-group">
                            <label for="file{{ $id ?? 'new' }}">File</label>

                            <input
                                type="file"
                                class="form-control-file"
                                id="file{{ $id ?? 'new' }}"
                                name="file"
                                accept="application/pdf, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document, application/vnd.ms-excel, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                                {{ $id ? '' : 'required' }}>

                            @if ($id && $sop?->file)
                                <div class="mt-2">
                                    <p class="mb-1">File saat ini:</p>

                                    <a href="{{ asset('storage/' . $sop->file) }}" target="_blank">Lihat File</a>
                                </div>
                            @endif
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
