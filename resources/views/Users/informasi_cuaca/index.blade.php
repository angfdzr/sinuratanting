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
                    <h1 class="display-4 text-white animated zoomIn">Informasi Cuaca</h1>
                    <a href="index.html" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">Informasi Cuaca</a>
                </div>
            </div>
        </div>
    </div><br>
    <!-- Navbar & Carousel End -->

    {{-- Content Section --}}
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" style="background: #f8f9fa;">
        <div class="container">
            <h4 class="text-center mb-4 text-primary"><i class="fas fa-cloud-sun mr-2"></i>Informasi Cuaca Daerah</h4>

            <!-- Tiga tombol informasi cuaca daerah dengan lebih banyak jarak dan styling -->
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <a href="http://202.90.199.132/aws-new/monitoring/3000000016" target="_blank"
                        class="btn btn-outline-primary btn-lg px-5 py-3 w-100 shadow-lg rounded-pill hover-zoom">
                        <i class="fas fa-cloud-showers-heavy mr-2"></i>Merak
                    </a>
                </div>
                <div class="col-md-4 mb-4">
                    <a href="http://202.90.199.132/aws-new/monitoring/3000000027" target="_blank"
                        class="btn btn-outline-primary btn-lg px-5 py-3 w-100 shadow-lg rounded-pill hover-zoom">
                        <i class="fas fa-cloud-showers-heavy mr-2"></i>Ciwandan
                    </a>
                </div>
                <div class="col-md-4 mb-4">
                    <a href="http://202.90.199.132/aws-new/monitoring/3000000004" target="_blank"
                        class="btn btn-outline-primary btn-lg px-5 py-3 w-100 shadow-lg rounded-pill hover-zoom">
                        <i class="fas fa-cloud-showers-heavy mr-2"></i>Bakauheni
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" style="background: #f8f9fa;">
        <div class="container">
            <h4 class="text-center mb-4 text-primary"><i class="fas fa-cloud-sun mr-2"></i>Informasi Cuaca</h4>
            <div class="text-center mb-4">
                <a href="https://maritim.bmkg.go.id/radar" target="_blank"
                    class="btn btn-primary btn-lg px-5 py-3 shadow-lg rounded-pill">
                    <i class="fas fa-ship mr-2"></i>Lihat Kecepatan Arus Terkini
                </a>
            </div>
            <p class="text-center mt-3 text-muted">
                Klik tombol di atas untuk mendapatkan informasi cuaca terbaru.
            </p>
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
