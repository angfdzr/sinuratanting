<div class="container-fluid bg-dark text-light mt-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-6">
                <div class="row gx-5">
                    <div class="col-lg-4 col-md-12 pt-5 mb-5">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="text-light mb-0">Contact</h3>
                        </div>
                        <div class="d-flex mb-2">
                            <i class="bi bi-geo-alt text-primary me-2"></i>
                            <p class="mb-0">{{ $dataContact->address }}</p>
                        </div>
                        <div class="d-flex mb-2">
                            <i class="bi bi-envelope-open text-primary me-2"></i>
                            <p class="mb-0">{{ $dataContact->email }}</p>
                        </div>
                        <div class="d-flex mb-2">
                            <i class="bi bi-telephone text-primary me-2"></i>
                            <p class="mb-0">{{ $dataContact->main_phone }}</p>
                        </div>
                        <div class="d-flex mb-2">
                            <i class="bi bi-telephone text-primary me-2"></i>
                            <p class="mb-0">{{ $dataContact->secondary_phone }}</p>
                        </div>
                        <div class="d-flex mt-4">
                            @foreach ($dataSosmed as $item)
                                <a class="btn btn-primary btn-square me-2" href="{{ $item->link }}"><i
                                        class="{{ $item->icon }} fw-normal"></i></a>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="text-light mb-0">Quick Links</h3>
                        </div>
                        <div class="link-animated d-flex flex-column justify-content-start">
                            <a class="text-light mb-2" href="index.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Home</a>
                            <a class="text-light mb-2" href="sejarah.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Sejarah</a>
                            <a class="text-light mb-2" href="tugasfungsi.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Tugas dan Fungsi</a>
                            <a class="text-light mb-2" href="struktur.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Struktur Organisasi</a>
                            <a class="text-light mb-2" href="dasarhukum.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Dasar Hukum</a>
                            <a class="text-light" href="arpel.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Area Pelayanan</a>
                            <a class="text-light mb-2" href="infocu.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Informasi Cuaca Harian</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="text-light mb-0">Popular Links</h3>
                        </div>
                        <div class="link-animated d-flex flex-column justify-content-start">
                            <a class="text-light mb-2" href="tatacara.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Tata Cara Berlalu Lintas</a>
                            <a class="text-light mb-2" href="syarat.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Layananan VTS</a>
                            <a class="text-light mb-2" href="berita.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Berita</a>
                            <a class="text-light mb-2" href="pnbp.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>PNP Rambu</a>
                            <a class="text-light mb-2" href="sop.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>SOP</a>
                            <a class="text-light" href="produk.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Produk</a>
                            <a class="text-light" href="contact.html"><i
                                    class="bi bi-arrow-right text-primary me-2"></i>Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid text-white" style="background: #061429;">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-12">
                <!-- Logo Section -->
                <div class="d-flex justify-content-center mt-4">
                    @foreach ($dataFooterLogo as $item)
                        <img src="{{ asset('storage/' . $item->file) }}" alt="Logo" class="img-fluid mx-3"
                            style="max-width: 80px; object-fit: contain;">
                    @endforeach
                </div>
                <div class="d-flex align-items-center justify-content-center" style="height: 75px;">
                    <!-- Teks Footer -->
                    <p class="mb-0">
                        <span>Copyright &copy; MERAK VTS | 2024</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
