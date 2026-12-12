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
                    <h1 class="display-4 text-white animated zoomIn">Kontak Kami</h1>
                    <a href="/" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">Kontak Kami</a>
                </div>
            </div>
        </div>
    </div><br>
    <!-- Navbar & Carousel End -->

    {{-- Content Section --}}
    {{-- Content Section: Contact --}}
    @php
        // Sesuaikan phone, email, address dengan nama kolom di tabel contacts
        $telepon = $dataContact->phone ?? '+62 821 1482 9973';
        $email = $dataContact->email ?? 'vtsmerak@gmail.com';
        $alamat = $dataContact->address ?? 'Jl. Mayjend. Soetoyo No.87, Merak, Banten';

        $kontak = [
            ['fa-phone-alt', 'Telepon', $telepon, 'tel:' . preg_replace('/[^0-9+]/', '', $telepon), 'Hubungi'],
            ['fa-envelope-open', 'Email', $email, 'mailto:' . $email, 'Kirim Email'],
            [
                'fa-map-marker-alt',
                'Alamat Kantor',
                $alamat,
                'https://www.google.com/maps/search/?api=1&query=VTS+Merak',
                'Petunjuk Arah',
            ],
        ];
    @endphp

    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-4">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">Kontak Kami</h5>
                <h1 class="mb-0">Hubungi VTS Merak</h1>
            </div>

            <div class="row g-4 mb-4">
                @foreach ($kontak as [$ikon, $judul, $isi, $link, $tombol])
                    <div class="col-md-4">
                        <div class="card border-0 shadow h-100 text-center">
                            <div class="card-body d-flex flex-column align-items-center p-4">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mb-3"
                                    style="width: 70px; height: 70px;">
                                    <i class="fa {{ $ikon }} fa-lg text-white"></i>
                                </div>
                                <h5 class="mb-2">{{ $judul }}</h5>
                                <p class="text-muted text-break">{{ $isi }}</p>
                                <a href="{{ $link }}" class="btn btn-outline-primary mt-auto px-4"
                                    @if (str_starts_with($link, 'https')) target="_blank" rel="noopener" @endif>
                                    {{ $tombol }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="shadow rounded overflow-hidden">
                <iframe class="w-100 d-block" title="Peta lokasi VTS Merak"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3968.4432098848606!2d105.99714347498792!3d-5.933477994050863!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e4190c3d12afbf5%3A0x121acee81ddfc55f!2sVTS%20Merak!5e0!3m2!1sen!2sid!4v1729564570723!5m2!1sen!2sid"
                    style="height: 450px; border: 0;" allowfullscreen loading="lazy"></iframe>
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
