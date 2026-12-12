@extends('layouts.app')
@section('content_title', 'Kelola Struktur Organisasi')
@section('title', 'Struktur Organisasi - Sinuratanting')
@section('content')
    <style>
        .form-control:disabled {
            background-color: #f8f9fa;
            opacity: 1;
        }

        .contact-card {
            border-radius: 10px;
        }
    </style>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-bullseye"></i> Struktur Organisasi</h5>

            <div class="ml-auto">
                @if (!$strukturs)
                    <button class="btn btn-primary" id="btnTambah"><i class="fas fa-plus"></i> Tambah Struktur Organisasi</button>
                @else
                    <button type="button" class="btn btn-warning" id="btnEdit"><i class="fas fa-edit"></i>
                        Edit</button>

                    <form action="{{ route('profil.struktur.destroy') }}" method="post" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" data-confirm-delete="true"><i
                                class="fas fa-trash"></i> Hapus</button>
                    </form>
                @endif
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
            <form action="{{ $strukturs ? route('profil.struktur.update') : route('profil.struktur.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                @if ($strukturs)
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label for="image" class="form-label">Gambar Organisasi</label>
                    <input type="file" class="form-control contact-input" id="image" name="image"
                        accept="image/*" disabled>
                    @if ($strukturs && $strukturs->image)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $strukturs->image) }}" alt="Struktur Organisasi" class="img-fluid" style="max-width: 300px;" {{ old('image', $strukturs->image ?? 'No Image') }}>
                        </div>
                    @endif
                </div>
                <hr>
                <div id="formActions" class="text-right d-none">
                    <button type="button" class="btn btn-secondary" id="btnBatal"><i class="fas fa-times"></i> Batal</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnTambah = document.getElementById('btnTambah');
            const btnEdit = document.getElementById('btnEdit');
            const btnBatal = document.getElementById('btnBatal');
            const formActions = document.getElementById('formActions');
            const contactInputs = document.querySelectorAll('.contact-input');

            function toggleFormState(isEditing) {
                contactInputs.forEach(input => {
                    input.disabled = !isEditing;
                });
                formActions.classList.toggle('d-none', !isEditing);
                if (isEditing) {
                    btnTambah?.classList.add('d-none');
                    btnEdit?.classList.add('d-none');
                } else {
                    btnTambah?.classList.remove('d-none');
                    btnEdit?.classList.remove('d-none');
                }
            }

            btnTambah?.addEventListener('click', () => toggleFormState(true));
            btnEdit?.addEventListener('click', () => toggleFormState(true));
            btnBatal?.addEventListener('click', () => toggleFormState(false));
        });
    </script>
@endsection