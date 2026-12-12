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
                    <h1 class="display-4 text-white animated zoomIn">Dasar Hukum</h1>
                    <a href="index.html" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">Dasar Hukum</a>
                </div>
            </div>
        </div>
    </div><br>
    <!-- Navbar & Carousel End -->

    {{-- Content Section --}}
    <div class="text-center pb-4 wow fadeInUp" data-wow-delay="0.1s">
        <h3 class="section-title bg-white text-center text-primary px-3 d-inline-block"
            style="border-radius: 50px; padding: 10px 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">Dasar Hukum</h3>
    </div>

    <div class="container py-5">
        <div class="row">
            {{-- Kartu 1: Regulasi --}}
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h4 class="card-title text-secondary">
                            <i class="bi bi-file-earmark-text me-2 text-primary"></i>REGULASI
                        </h4>
                        <ul class="list-unstyled text-muted">
                            @forelse ($regulasi as $dokumen)
                                <li class="mb-2">
                                    <i class="bi bi-file-earmark-check text-primary"></i>
                                    @if ($dokumen->url)
                                        <a href="{{ $dokumen->url }}" target="_blank" rel="noopener"
                                            @unless ($dokumen->link_eksternal) onclick="openPdf(event, this.href)" @endunless>
                                            <strong>{{ $dokumen->nomor_dokumen }}</strong> - {{ $dokumen->judul }}
                                        </a>
                                    @else
                                        <strong>{{ $dokumen->nomor_dokumen }}</strong> - {{ $dokumen->judul }}
                                    @endif
                                </li>
                            @empty
                                <li>Belum ada dokumen.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Kartu 2: Standar, dikelompokkan per kategori --}}
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h4 class="card-title text-secondary">
                            <i class="bi bi-file-earmark-code me-2 text-primary"></i>STANDAR
                        </h4>
                        @forelse ($standar as $namaKategori => $daftar)
                            @if ($namaKategori === 'Operator, Supervisor & Instructor Competency')
                                <p class="fw-bold mb-1">IALA Model Course</p>
                            @endif
                            <h6 class="text-primary fw-bold mt-3">{{ $namaKategori }}</h6>
                            <ul class="list-unstyled text-muted">
                                @foreach ($daftar as $dokumen)
                                    <li class="mb-2">
                                        <i class="bi bi-file-earmark-text text-primary"></i>
                                        @if ($dokumen->url)
                                            <a href="{{ $dokumen->url }}" target="_blank" rel="noopener"
                                                @unless ($dokumen->link_eksternal) onclick="openPdf(event, this.href)" @endunless>
                                                {{ $dokumen->nomor_dokumen ?: $dokumen->judul }}
                                            </a>
                                        @else
                                            {{ $dokumen->nomor_dokumen ?: $dokumen->judul }}
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @empty
                            <p class="text-muted">Belum ada dokumen.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal PDF --}}
    <div id="pdfModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9999;">
        <div style="position:relative; width:80%; height:80%; margin:5% auto; background:#fff;">
            <button type="button" onclick="closePdf()"
                style="position:absolute; top:-40px; right:0; background:red; color:#fff; padding:5px 12px;">X</button>
            <iframe id="pdfIframe" style="width:100%; height:100%;" frameborder="0"></iframe>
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


    <script>
        function openPdf(event, url) {
            event.preventDefault();
            document.getElementById('pdfIframe').src = url;
            document.getElementById('pdfModal').style.display = 'block';
        }

        function closePdf() {
            document.getElementById('pdfModal').style.display = 'none';
            document.getElementById('pdfIframe').removeAttribute('src');
        }
    </script>

</body>

</html>
