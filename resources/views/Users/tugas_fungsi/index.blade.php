<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Merak VTS</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="/img/logo.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('sinuratanting') }}/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="{{ asset('sinuratanting') }}/lib/animate/animate.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('sinuratanting') }}/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('sinuratanting') }}/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <x-top-bar :data-contact="$dataContact" :data-sosmed="$dataSosmed" />
    <!-- Topbar End -->


    <!-- Navbar & Carousel Start -->
    <div class="container-fluid position-relative p-0">
        <x-users.navbar :data-logo="$dataLogo" />
        <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
            <div class="row py-5">
                <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                    <h1 class="display-4 text-white animated zoomIn">Tugas dan Fungsi</h1>
                    <a href="index.html" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">Tugas dan Fungsi</a>
                </div>
            </div>
        </div>
    </div><br>
    <!-- Navbar & Carousel End -->

    {{-- Content Section --}}
    <div class="container-xxl py-10">
    <div class="container">
        <div class="text-center pb-4 wow fadeInUp" data-wow-delay="0.1s">
            <h3 class="section-title bg-white text-center text-primary px-3 d-inline-block" style="border-radius: 50px; padding: 10px 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); color: black;">Fungsi dan Manfaat</h3>
        </div><br><br>

        <div class="row gy-4 justify-content-center">
            <div class="col-lg-10 col-sm-10 text-center pt-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative border border-primary pt-5 pb-4 px-4" style="border-radius: 15px; background-color: #e6f7ff;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle position-absolute top-0 start-50 translate-middle shadow" style="width: 100px; height: 100px;">
                        <i class="fa fa-life-ring fa-3x text-white"></i> <!-- Ikon untuk keselamatan jiwa di laut -->
                    </div>
                    <h5 class="mt-4">Fungsi Utama</h5>
                    <hr class="w-25 mx-auto bg-primary mb-1">
                    <hr class="w-50 mx-auto bg-primary mt-0">
    
                    <ol class="list-unstyled" style="text-align: justify; font-family: 'Times New Roman', Times, serif; color: black;">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fa fa-life-ring fa-2x me-3" style="color: #007bff;"></i>
                            <span>Keselamatan Jiwa di Laut<br><small>SAFETY OF LIFE AT SEA</small></span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fa fa-ship fa-2x me-3" style="color: #007bff;"></i>
                            <span>Keselamatan & Efisiensi Pelayaran<br><small>SAFE & EFFICIENT NAVIGATION</small></span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fa fa-leaf fa-2x me-3" style="color: #007bff;"></i>
                            <span>Perlindungan Lingkungan Maritim<br><small>PROTECT MARINE ENVIRONMENT</small></span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fa fa-water fa-2x me-3" style="color: #007bff;"></i>
                            <span>Perlindungan Area Pantai<br><small>PROTECT ADJACENT SHORE AREA</small></span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fa fa-tools fa-2x me-3" style="color: #007bff;"></i>
                            <span>Perlindungan Pekerjaan & Instalasi Lepas Pantai<br><small>PROTECT WORKSITE & OFFSHORE INSTALLATION</small></span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fa fa-exclamation-triangle fa-2x me-3" style="color: #007bff;"></i>
                            <span>Mencegah Dampak Negatif Dari Pergerakan Lalulintas Pelayaran<br><small>ANTICIPATE ADVERSE POSSIBLE EFFECT OF MARINE TRAFFIC</small></span>
                        </li>
                    </ol>
                </div>
            </div>
        </div><br><br>

        <div class="row gy-4 justify-content-center">
            <div class="col-lg-10 col-sm-10 text-center pt-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative border border-primary pt-5 pb-4 px-4" style="border-radius: 15px; background-color: #e6f7ff;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle position-absolute top-0 start-50 translate-middle shadow" style="width: 100px; height: 100px;">
                        <i class="fa fa-check-circle fa-3x text-white"></i> <!-- Ikon untuk manfaat utama -->
                    </div>
                    <h5 class="mt-4">Manfaat Utama</h5>
                    <hr class="w-25 mx-auto bg-primary mb-1">
                    <hr class="w-50 mx-auto bg-primary mt-0">

                    <div class="mb-4 text-start">
                        <h6 class="mt-3"><i class="fa fa-check-circle me-2" style="color: #007bff;"></i>Manfaat Pokok</h6>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-check me-2" style="color: #28a745;"></i>
                                <span>Pencegahan Tubrukan di Laut</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-check me-2" style="color: #28a745;"></i>
                                <span>Keselamatan Pelayaran</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-check me-2" style="color: #28a745;"></i>
                                <span>Keselamatan Jiwa di Laut</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-check me-2" style="color: #28a745;"></i>
                                <span>Perlindungan Lingkungan Maritim</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-check me-2" style="color: #28a745;"></i>
                                <span>Bantuan Bernavigasi</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-check me-2" style="color: #28a745;"></i>
                                <span>Dukungan SAR & Investigasi</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mb-4 text-start">
                        <h6 class="mt-3"><i class="fa fa-dollar-sign me-2" style="color: #007bff;"></i>Manfaat Ekonomi</h6>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-dollar-sign me-2" style="color: #28a745;"></i>
                                <span>Kelancaran & Efisiensi Bernavigasi → Efficient Logistic Cost</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-dollar-sign me-2" style="color: #28a745;"></i>
                                <span>PNBP Jasa Kenavigasian Jasa Telekomunikasi Pelayaran → Penerimaan Negara</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-dollar-sign me-2" style="color: #28a745;"></i>
                                <span>Perlindungan Bangunan di Perairan & Instalasi Bawah Air → Mendukung aspek politis, ekonomi & strategis</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-dollar-sign me-2" style="color: #28a745;"></i>
                                <span>Pengembangan Layanan Tambahan (Allied Services) → On-going development: E-Pilotage & E-Navigation</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-dollar-sign me-2" style="color: #28a745;"></i>
                                <span>Compliance terhadap Standar dan Regulasi Internasional → Daya Saing Layanan Kepelabuhanan & Lalulintas Pelayaran</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-dollar-sign me-2" style="color: #28a745;"></i>
                                <span>Meningkatkan efisiensi dan keamanan pelayaran serta aktivitas ekonomi maritim.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="text-start">
                        <h6 class="mt-3"><i class="fa fa-globe me-2" style="color: #007bff;"></i>Manfaat Strategis</h6>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-globe me-2" style="color: #28a745;"></i>
                                <span>Dukungan Keamanan Laut (LRIT Support)</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-globe me-2" style="color: #28a745;"></i>
                                <span>Dukungan Penegakan Hukum di Laut</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-globe me-2" style="color: #28a745;"></i>
                                <span>Pemantauan Kegiatan Ilegal di Perairan & Pencemaran Laut</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-globe me-2" style="color: #28a745;"></i>
                                <span>Data Sharing / Exchange Lintas Kementerian & Lembaga</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fa fa-globe me-2" style="color: #28a745;"></i>
                                <span>International Compliances → Posisi Indonesia di Internasional</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

    <!-- Full Screen Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input type="text" class="form-control bg-transparent border-primary p-3"
                            placeholder="Type search keyword">
                        <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Full Screen Search End -->

    <!-- Footer Start -->
    <x-user-footer.footer :data-contact="$dataContact" :data-sosmed="$dataSosmed" :data-footer-logo="$dataFooterLogo" />
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i
            class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sinuratanting') }}/lib/wow/wow.min.js"></script>
    <script src="{{ asset('sinuratanting') }}/lib/easing/easing.min.js"></script>
    <script src="{{ asset('sinuratanting') }}/lib/waypoints/waypoints.min.js"></script>
    <script src="{{ asset('sinuratanting') }}/lib/counterup/counterup.min.js"></script>
    <script src="{{ asset('sinuratanting') }}/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('sinuratanting') }}/js/main.js"></script>
</body>

</html>
