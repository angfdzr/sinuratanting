<div>
    <button type="button" class="btn {{ $id ? 'btn-warning' : 'btn-primary' }}" data-toggle="modal"
        data-target="#formSosmed{{ $id ?? '' }}">
        @if ($id)
            <i class="fas fa-edit"></i>
        @else
            <i class="fas fa-plus"></i> Tambah Sosmed
        @endif
    </button>

    <div class="modal fade" id="formSosmed{{ $id ?? '' }}">
        <form action="{{ route('sosmeds.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id ?? '' }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Edit Sosmed' : 'Tambah Sosmed' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Nama Sosmed</label>
                            <input type="text" class="form-control" id="name" name="name"
                                value="{{ $name ?? '' }}">
                                <small class="form-text text-muted">Masukkan nama sosial media</small>
                        </div>
                        <div class="form-group">
                            <label for="icon">Icon</label>
                            <input type="text" class="form-control" id="icon" name="icon"
                                value="{{ $icon ?? '' }}">
                                <small class="form-text text-muted">Contoh: fab fa-facebook</small>
                        </div>
                        <div class="form-group">
                            <label for="link">Link</label>
                            <input type="text" class="form-control" id="link" name="link"
                                value="{{ $link ?? '' }}">
                                <small class="form-text text-muted">Contoh: https://www.facebook.com/yourpage</small>
                        </div>
                        <div class="form-group">
                            <label for="is_active">Status</label>
                            <select class="form-control" id="is_active" name="is_active">
                                <option value="1" {{ isset($is_active) && $is_active ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ isset($is_active) && !$is_active ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                            <small class="form-text text-muted">Pilih status sosmed</small>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </form>
    </div>
    <!-- /.modal -->
</div>
