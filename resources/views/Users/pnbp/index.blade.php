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
                    <h1 class="display-4 text-white animated zoomIn">PNBP Rambu</h1>
                    <a href="index.html" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">PNBP Rambu</a>
                </div>
            </div>
        </div>
    </div><br>
    <!-- Navbar & Carousel End -->

    {{-- Content Section --}}
    {{-- Content Section: resources/views/Users/pnbp/index.blade.php --}}
    <style>
        .pnbp-content {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            text-align: justify;
            line-height: 1.6;
            overflow-wrap: break-word;
        }

        .pnbp-content ul,
        .pnbp-content ol {
            text-align: left;
        }

        .pnbp-content img {
            max-width: 100%;
            height: auto;
        }

        .pnbp-content table {
            width: 100%;
        }
    </style>

    <div class="container-xxl py-10">
        <div class="container">
            <div class="text-center pb-4 wow fadeInUp" data-wow-delay="0.1s">
                <h3 class="section-title bg-white text-center text-primary px-3 d-inline-block"
                    style="border-radius: 50px; padding: 10px 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    PNBP Rambu
                </h3>
            </div><br>

            @forelse ($dataPnbp as $pnbp)
                @if ($pnbp->content)
                    <div class="row justify-content-center mb-4">
                        <div class="col-lg-8 col-md-10 pt-4 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="position-relative border border-primary pt-5 pb-4 px-4"
                                style="border-radius: 15px; background-color: #e6f7ff; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                                <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle position-absolute top-0 start-50 translate-middle shadow"
                                    style="width: 100px; height: 100px;">
                                    <i class="fa fa-check fa-3x text-white"></i>
                                </div>
                                <div class="pnbp-content mt-4">
                                    {!! $pnbp->content !!}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($pnbp->image)
                    <div class="text-center">
                        <img src="{{ asset('storage/' . $pnbp->image) }}" alt="PNBP Rambu"
                            style="max-width: 100%; height: auto;">
                    </div>
                @endif

                @if ($pnbp->file)
                    <div class="mt-5 text-center">
                        <h4 class="text-primary">{{ $pnbp->file_name ?: 'Dokumen PNBP' }}</h4>
                        <embed src="{{ asset('storage/' . $pnbp->file) }}" type="application/pdf" width="100%"
                            height="600px" style="border: 1px solid #ccc; border-radius: 10px;">
                        <a href="{{ asset('storage/' . $pnbp->file) }}" target="_blank" rel="noopener"
                            class="btn btn-primary mt-3">Buka PDF</a>
                    </div>
                @endif
            @empty
                <p class="text-center">Belum ada data PNBP.</p>
            @endforelse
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
