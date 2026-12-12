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

        <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="/sinuratanting/img/BG.png" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <div class="header-content">
                                <h3 class="text-white text-uppercase mb-1 animated slideInDown">
                                    Kementerian Perhubungan
                                </h3>
                                <h3 class="text-white text-uppercase mb-3 animated slideInDown">
                                    Direktorat Jenderal Perhubungan Laut<br>
                                    Distrik Navigasi Tipe B Tanjung Priok
                                </h3>

                            </div>

                            <h1 class="display-1 text-white mb-md-4 animated zoomIn">MERAK VTS</h1>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="/sinuratanting/img/BG.png" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <div class="header-content">
                                <h3 class="text-white text-uppercase mb-1 animated slideInDown">
                                    Kementerian Perhubungan
                                </h3>
                                <h3 class="text-white text-uppercase mb-3 animated slideInDown">
                                    Direktorat Jenderal Perhubungan Laut<br>
                                    Distrik Navigasi Tipe B Tanjung Priok
                                </h3>
                            </div>
                            <h1 class="display-1 text-white mb-md-4 animated zoomIn">MERAK VTS</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><br>
    <!-- Navbar & Carousel End -->

    <!-- Berita Terkini Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <!-- Fullscreen Video Section -->
            <div class="row justify-content-center mt-0">
                <!-- Video 1 -->
                <div class="col-12 mb-5">
                    <h4 class="text-center text-primary font-weight-bold"
                        style="font-family: 'Playfair Display', serif; 
                               text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3); 
                               line-height: 1.8; 
                               letter-spacing: 0.5px; 
                               padding: 10px; 
                               background: linear-gradient(to right, #ffffff, #f0f8ff); 
                               border-radius: 8px; 
                               box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                        Indonesia mengukir sejarah baru dalam kancah maritim Internasional sebagai negara kepulauan
                        (archipelagic state) pertama di dunia yang memiliki bagan pemisahan alur laut atau Traffic
                        Separation Scheme (TSS)
                    </h4>



                    <div class="video-container">
                        <video class="video" controls>
                            <source src="/sinuratanting/video/video1.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
                <!-- Video 2 -->
                <div class="col-12 mb-5">
                    <h4 class="text-center text-dark"></h4>
                    <div class="video-container">
                        <video class="video" controls>
                            <source src="/sinuratanting/video/video2.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add this CSS to make the videos fill the screen -->
    <style>
        .video-container {
            position: relative;
            overflow: hidden;
            padding-top: 56.25%;
            /* Aspect ratio 16:9 */
            width: 100%;
            height: 100vh;
            /* Make the container take the full viewport height */
        }

        .video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Ensures the video covers the entire container */
        }

        h4 {
            margin-bottom: 20px;
            /* Adds some space below the title */
            font-size: 1.5rem;
            /* Adjusts title size */
            text-align: center;
            color: #333;
            /* Dark text color */
        }

        .row {
            margin: 0;
            padding: 0;
        }
    </style>
    </div>
    </div>
    <!-- Berita Terkini End -->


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
