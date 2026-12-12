@extends('layouts.app')

@section('title', 'Contact Page - Sinuratanting')

@section('content_title', 'Contact')

@section('content')

    {{-- Leaflet CSS --}}
    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        #map {
            height: 350px;
            width: 100%;
            border-radius: 8px;
            z-index: 1;
        }

        .form-control:disabled {
            background-color: #f8f9fa;
            opacity: 1;
        }

        .contact-card {
            border-radius: 10px;
        }
    </style>

    <div class="card contact-card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="fas fa-address-book mr-2"></i>
                Informasi Kontak
            </h5>

            <div class="ml-auto">

                {{-- Jika data belum ada --}}
                @if (!$contact)
                    <button type="button"
                        class="btn btn-primary"
                        id="btnTambah">

                        <i class="fas fa-plus"></i>
                        Tambah Kontak

                    </button>
                @else

                    {{-- Jika data sudah ada --}}
                    <button type="button"
                        class="btn btn-warning"
                        id="btnEdit">

                        <i class="fas fa-edit"></i>
                        Edit Kontak

                    </button>

                    <form action="{{ route('contacts.destroy') }}"
                        method="POST"
                        class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="btn btn-danger" data-confirm-delete="true">

                            <i class="fas fa-trash"></i>
                            Hapus

                        </button>

                    </form>

                @endif

            </div>

        </div>

        <div class="card-body">

            {{-- Form Contact --}}
            <form id="contactForm"
                action="{{ $contact ? route('contacts.update') : route('contacts.store') }}"
                method="POST">

                @csrf

                @if ($contact)
                    @method('PUT')
                @endif

                <div class="row">

                    {{-- Informasi Kontak --}}
                    <div class="col-md-6">

                        <h5 class="mb-3">
                            <i class="fas fa-phone-alt mr-2"></i>
                            Detail Kontak
                        </h5>

                        {{-- Telepon Utama --}}
                        <div class="form-group">

                            <label for="main_phone">
                                Telepon Utama
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="main_phone"
                                id="main_phone"
                                class="form-control contact-input"
                                value="{{ old('main_phone', $contact->main_phone ?? '') }}"
                                placeholder="Masukkan telepon utama"
                                required
                                disabled>

                        </div>

                        {{-- Telepon Sekunder --}}
                        <div class="form-group">

                            <label for="secondary_phone">
                                Telepon Sekunder
                            </label>

                            <input type="text"
                                name="secondary_phone"
                                id="secondary_phone"
                                class="form-control contact-input"
                                value="{{ old('secondary_phone', $contact->secondary_phone ?? '') }}"
                                placeholder="Masukkan telepon sekunder"
                                disabled>

                        </div>

                        {{-- Email --}}
                        <div class="form-group">

                            <label for="email">
                                Email
                                <span class="text-danger">*</span>
                            </label>

                            <input type="email"
                                name="email"
                                id="email"
                                class="form-control contact-input"
                                value="{{ old('email', $contact->email ?? '') }}"
                                placeholder="Masukkan email"
                                required
                                disabled>

                        </div>

                        {{-- Alamat --}}
                        <div class="form-group">

                            <label for="address">
                                Alamat
                                <span class="text-danger">*</span>
                            </label>

                            <textarea name="address"
                                id="address"
                                rows="3"
                                class="form-control contact-input"
                                placeholder="Masukkan alamat"
                                required
                                disabled>{{ old('address', $contact->address ?? '') }}</textarea>

                            {{-- <textarea name="address" id="summernote" class="contact-input" disabled>{{ old('address', $contact->address ?? '') }}</textarea> --}}

                        </div>

                        {{-- Label --}}
                        <div class="form-group">

                            <label for="label">
                                Label Lokasi
                            </label>

                            <input type="text"
                                name="label"
                                id="label"
                                class="form-control contact-input"
                                value="{{ old('label', $contact->label ?? '') }}"
                                placeholder="Contoh: Kantor Utama"
                                disabled>

                        </div>

                    </div>

                    {{-- Informasi Lokasi --}}
                    <div class="col-md-6">

                        <h5 class="mb-3">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            Lokasi Kontak
                        </h5>

                        <div class="alert alert-info py-2">

                            <small>
                                <i class="fas fa-info-circle"></i>
                                Klik pada peta atau geser marker
                                untuk menentukan koordinat lokasi.
                            </small>

                        </div>

                        {{-- Peta --}}
                        <div id="map"></div>

                        {{-- Koordinat --}}
                        <div class="row mt-3">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="latitude">
                                        Latitude
                                    </label>

                                    <input type="number"
                                        step="any"
                                        name="latitude"
                                        id="latitude"
                                        class="form-control contact-input"
                                        value="{{ old('latitude', $contact->latitude ?? '') }}"
                                        placeholder="Latitude"
                                        readonly
                                        disabled>

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="longitude">
                                        Longitude
                                    </label>

                                    <input type="number"
                                        step="any"
                                        name="longitude"
                                        id="longitude"
                                        class="form-control contact-input"
                                        value="{{ old('longitude', $contact->longitude ?? '') }}"
                                        placeholder="Longitude"
                                        readonly
                                        disabled>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <hr>

                {{-- Tombol Simpan dan Batal --}}
                <div id="formActions" class="text-right d-none">

                    <button type="button"
                        class="btn btn-secondary"
                        id="btnBatal">

                        <i class="fas fa-times"></i>
                        Batal

                    </button>

                    <button type="submit"
                        class="btn btn-success">

                        <i class="fas fa-save"></i>
                        <span id="saveText">
                            Simpan Kontak
                        </span>

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- Leaflet JS --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==============================
            // KONFIGURASI
            // ==============================

            const hasContact = @json((bool) $contact);

            const defaultLat = -6.1200;
            const defaultLng = 106.1500;

            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');

            const btnTambah = document.getElementById('btnTambah');
            const btnEdit = document.getElementById('btnEdit');
            const btnBatal = document.getElementById('btnBatal');

            const formActions = document.getElementById('formActions');
            const saveText = document.getElementById('saveText');

            const inputs = document.querySelectorAll('.contact-input');

            const contactForm = document.getElementById('contactForm');

            let isEditing = false;

            // ==============================
            // INISIALISASI PETA
            // ==============================

            const savedLat = parseFloat(latitudeInput.value);
            const savedLng = parseFloat(longitudeInput.value);

            const hasCoordinates =
                Number.isFinite(savedLat) &&
                Number.isFinite(savedLng);

            const initialLat = hasCoordinates ? savedLat : defaultLat;
            const initialLng = hasCoordinates ? savedLng : defaultLng;

            const map = L.map('map').setView(
                [initialLat, initialLng],
                hasCoordinates ? 15 : 10
            );

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            // ==============================
            // MARKER
            // ==============================

            let marker = null;

            if (hasCoordinates) {

                marker = L.marker(
                    [initialLat, initialLng], {
                        draggable: false
                    }
                ).addTo(map);

            }

            // ==============================
            // UPDATE KOORDINAT
            // ==============================

            function updateCoordinates(lat, lng) {

                latitudeInput.value = lat.toFixed(7);
                longitudeInput.value = lng.toFixed(7);

                if (marker) {

                    marker.setLatLng([lat, lng]);

                } else {

                    marker = L.marker(
                        [lat, lng], {
                            draggable: true
                        }
                    ).addTo(map);

                    marker.on('dragend', function(event) {

                        const position = event.target.getLatLng();

                        updateCoordinates(position.lat, position.lng);

                    });

                }

            }

            // ==============================
            // KLIK PETA
            // ==============================

            map.on('click', function(event) {

                if (!isEditing) {
                    return;
                }

                updateCoordinates(
                    event.latlng.lat,
                    event.latlng.lng
                );

            });

            // ==============================
            // MODE EDIT / CREATE
            // ==============================

            function enableForm() {

                isEditing = true;

                inputs.forEach(input => {
                    input.disabled = false;
                });

                formActions.classList.remove('d-none');

                if (btnTambah) {
                    btnTambah.classList.add('d-none');
                }

                if (btnEdit) {
                    btnEdit.classList.add('d-none');
                }

                if (marker) {
                    marker.dragging.enable();
                }

                saveText.textContent = hasContact ?
                    'Simpan Perubahan' :
                    'Simpan Kontak';

                setTimeout(() => {
                    map.invalidateSize();
                }, 100);

            }

            // ==============================
            // MODE VIEW
            // ==============================

            function disableForm() {

                isEditing = false;

                inputs.forEach(input => {
                    input.disabled = true;
                });

                formActions.classList.add('d-none');

                if (btnTambah) {
                    btnTambah.classList.remove('d-none');
                }

                if (btnEdit) {
                    btnEdit.classList.remove('d-none');
                }

                if (marker) {
                    marker.dragging.disable();
                }

            }

            // ==============================
            // EVENT TOMBOL
            // ==============================

            if (btnTambah) {

                btnTambah.addEventListener('click', function() {
                    enableForm();
                });

            }

            if (btnEdit) {

                btnEdit.addEventListener('click', function() {
                    enableForm();
                });

            }

            if (btnBatal) {

                btnBatal.addEventListener('click', function() {

                    // ke mode view
                    disableForm();

                });

            }

            // ==============================
            // VALIDASI SUBMIT
            // ==============================

            contactForm.addEventListener('submit', function(event) {

                if (!isEditing) {

                    event.preventDefault();
                    return;

                }

                // Aktifkan input sebelum submit
                inputs.forEach(input => {
                    input.disabled = false;
                });

            });

            // ==============================
            // KONDISI AWAL
            // ==============================

            disableForm();

            // Jika validasi server gagal, buka kembali form
            const hasErrors = @json($errors->any());

            if (hasErrors) {
                enableForm();
            }

            // Pastikan peta tampil dengan benar
            setTimeout(() => {
                map.invalidateSize();
            }, 300);

        });
    </script>

@endsection