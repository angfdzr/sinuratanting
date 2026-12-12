<div>

    {{-- Banner sambutan --}}
    <div class="callout callout-info">
        <h5>Selamat datang, {{ ucwords(auth()->user()->name) }}!</h5>
        <p class="mb-0">
            Panel admin <strong>Sinuratanting</strong>
            @if ($contact)
                &mdash; {{ $contact->label }}
            @endif
            <span class="float-sm-right text-muted">
                <i class="far fa-calendar-alt"></i>
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </span>
        </p>
    </div>

    {{-- Baris 1: Ringkasan utama --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalSop }}</h3>
                    <p>Total SOP</p>
                </div>
                <div class="icon"><i class="fas fa-file-alt"></i></div>
                <a href="{{ route('pelayanan.sop.index') }}" class="small-box-footer">
                    Kelola SOP <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalTataCara }}</h3>
                    <p>Total Tata Cara</p>
                </div>
                <div class="icon"><i class="fas fa-book-open"></i></div>
                <a href="{{ route('publikasi.tata-cara.index') }}" class="small-box-footer">
                    Kelola Tata Cara <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $totalSyarat }}</h3>
                    <p>Total Syarat Layanan</p>
                </div>
                <div class="icon"><i class="fas fa-clipboard-list"></i></div>
                <a href="{{ route('publikasi.syarat-layanan.index') }}" class="small-box-footer">
                    Kelola Syarat <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $totalPnbp }}</h3>
                    <p>Total Data PNBP</p>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
                <a href="{{ route('pelayanan.pnbp.index') }}" class="small-box-footer">
                    Kelola PNBP <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Baris 2: Info box tambahan --}}
    <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <span class="info-box-icon bg-primary"><i class="fas fa-gavel"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Dokumen Dasar Hukum</span>
                    <span class="info-box-number">{{ $totalDokumenHukum }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <span class="info-box-icon bg-secondary"><i class="fas fa-sitemap"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Kategori Dasar Hukum</span>
                    <span class="info-box-number">{{ $totalKategoriHukum }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <span class="info-box-icon bg-teal"><i class="fas fa-ship"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Area Pelayanan</span>
                    <span class="info-box-number">{{ $totalAreaPelayanan }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <span class="info-box-icon bg-indigo"><i class="fas fa-images"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Galeri Gambar</span>
                    <span class="info-box-number">{{ $totalGambar }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Kolom kiri: data terbaru --}}
        <div class="col-lg-7">

            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-alt mr-1"></i> SOP Terbaru</h3>
                    <div class="card-tools">
                        <a href="{{ route('pelayanan.sop.index') }}" class="btn btn-tool">Lihat semua</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Nama File</th>
                                <th style="width: 160px">Diunggah</th>
                                <th style="width: 70px" class="text-center">File</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sopTerbaru as $sop)
                                <tr>
                                    <td>{{ $sop->file_name }}</td>
                                    <td>{{ $sop->created_at?->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="text-center">
                                        <a href="{{ asset('storage/' . $sop->file) }}" target="_blank"
                                            class="btn btn-xs btn-outline-info"><i class="fas fa-download"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada SOP.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-gavel mr-1"></i> Dokumen Dasar Hukum Terbaru</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Nomor</th>
                                <th style="width: 70px">Tahun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dokumenTerbaru as $dok)
                                <tr>
                                    <td>{{ $dok->judul }}</td>
                                    <td>{{ $dok->nomor_dokumen ?? '-' }}</td>
                                    <td>{{ $dok->tahun ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada dokumen.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-bullseye mr-1"></i> Visi & Misi</h3>
                </div>
                <div class="card-body">
                    @if ($visiMisi)
                        <h6 class="text-bold">Visi</h6>
                        <p>{{ $visiMisi->visi }}</p>
                        <h6 class="text-bold">Misi</h6>
                        <ol class="pl-3 mb-0">
                            @foreach ($misi as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ol>
                    @else
                        <p class="text-muted mb-0">Visi & Misi belum diisi.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom kanan: kelengkapan & kontak --}}
        <div class="col-lg-5">

            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-tasks mr-1"></i> Kelengkapan Konten Website</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ $terisi }} dari {{ count($kelengkapan) }} bagian terisi</span>
                        <strong>{{ $persenKelengkapan }}%</strong>
                    </div>
                    <div class="progress mb-3">
                        <div class="progress-bar {{ $persenKelengkapan == 100 ? 'bg-success' : 'bg-warning' }}"
                            style="width: {{ $persenKelengkapan }}%"></div>
                    </div>
                    <ul class="list-unstyled mb-0">
                        @foreach ($kelengkapan as $item)
                            <li class="py-1">
                                @if ($item['ok'])
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                @else
                                    <i class="fas fa-exclamation-circle text-danger mr-1"></i>
                                @endif
                                {{ $item['label'] }}
                                @unless ($item['ok'])
                                    <span class="badge badge-danger float-right">Belum diisi</span>
                                @endunless
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-address-book mr-1"></i> Informasi Kontak</h3>
                </div>
                <div class="card-body">
                    @if ($contact)
                        <strong>{{ $contact->label }}</strong>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt mr-1"></i> {{ $contact->address }}
                        </p>
                        <p class="mb-1"><i class="fas fa-phone mr-1"></i> {{ $contact->main_phone }}</p>
                        @if ($contact->secondary_phone)
                            <p class="mb-1"><i class="fas fa-phone-alt mr-1"></i> {{ $contact->secondary_phone }}</p>
                        @endif
                        <p class="mb-0"><i class="fas fa-envelope mr-1"></i> {{ $contact->email }}</p>
                    @else
                        <p class="text-muted mb-0">Kontak belum diisi.</p>
                    @endif
                </div>
            </div>

            <div class="card card-outline card-dark">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-circle mr-1"></i> Akun Anda</h3>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>{{ ucwords(auth()->user()->name) }}</strong></p>
                    <p class="text-muted mb-0">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </div>
</div>