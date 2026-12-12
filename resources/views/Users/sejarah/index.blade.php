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
                    <h1 class="display-4 text-white animated zoomIn">Sejarah</h1>
                    <a href="index.html" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">Sejarah</a>
                </div>
            </div>
        </div>
    </div><br>
    <!-- Navbar & Carousel End -->

    {{-- Content Section --}}
    <div class="container-xxl py-10">
        <div class="container">
            <div class="text-center pb-4 wow fadeInUp" data-wow-delay="0.1s">
                <h3 class="section-title bg-white text-center text-primary px-3 d-inline-block"
                    style="border-radius: 50px; padding: 10px 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); color: black;">
                    Sejarah</h3>
            </div><br><br>
            <div class="row gy-10 gx-10 justify-content-center">
                <div class="col-lg-10 col-sm-10 text-center pt-10 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="position-relative border border-primary p-5 bg-light shadow">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle position-absolute top-0 start-50 translate-middle shadow"
                            style="width: 100px; height: 100px;">
                            <i class="fa fa-history fa-3x text-white"></i>
                        </div><br>
                        <h4 class="mt-5">Sejarah VTS</h4>
                        <hr class="w-25 mx-auto bg-primary mb-1">
                        <hr class="w-50 mx-auto bg-primary mt-0">

                        <p style="font-family: 'Times New Roman', Times, serif; color: black; text-align: justify;">
                            Selat Sunda merupakan selat yang menghubungkan pulau Jawa dan Sumatera di Indonesia, serta
                            menghubungkan Laut Jawa dengan Samudera Hindia. Pada titik tersempit, lebar selat Sunda
                            hanya sekitar 30 km. Beberapa pulau kecil terletak di selat ini, di antaranya pulau vulkanik
                            Krakatau.
                            Lalu lintas kapal yang beraktifitas di Selat Sunda kurang lebih 145 kapal per hari dan
                            kurang lebih 53.068 pergerakan kapal per tahun. Hal ini dapat berakibat pada resiko
                            kecelakaan kapal yang cukup tinggi.
                            Selat Sunda termasuk ke dalam Alur Laut Kepulauan Indonesia (ALKI) I, yang menghubungkan
                            Laut China Selatan dengan Samudera Hindia dengan melalui Selat Karimata. ALKI merupakan
                            hasil dari ratifikasi Hukum Laut Internasional UNCLOS 1982 yang dituangkan ke dalam
                            Undang-undang Republik Indonesia Nomor 17 Tahun 1985 dan juga diatur di dalam Peraturan
                            Pemerintah Nomor 37 Tahun 2002. Indonesia memiliki tiga ALKI sebagai jalur lintas kapal
                            asing di daerah kepulauan Indonesia secara damai. ALKI sendiri dimaksudkan agar pelayaran
                            kapal internasional dapat diselenggarakan secara berkelanjutan dan secepat mungkin dan juga
                            tidak terhalang dengan daerah territorial Indonesia yang berupa kepulauan.
                        </p>
                        <figure style="text-align: center;">
                            <img src="/sinuratanting/img/sejarah/image1.png" alt="Traffic Density di Selat Sunda"
                                style="display: block; margin-left: auto; margin-right: auto; width: 80%;">
                            <figcaption
                                style="font-family: 'Times New Roman', Times, serif; color: black; text-align: center; margin-top: 10px;">
                                Gambar 1: Menjelaskan mengenai jalur dari ketiga ALKI
                            </figcaption>
                        </figure>

                        <!-- Menambahkan gambar traffic density -->
                        <p style="font-family: 'Times New Roman', Times, serif; color: black; text-align: justify;">
                            Dengan adanya ALKI I tersebut membuat jalur pelayaran di daerah ini menjadi sangat padat,
                            ditambah lagi dengan adanya pelayaran yang berasal dari Pelabuhan Merak menuju ke Pelabuhan
                            Bakauheni dan sebaliknya juga membuat alur pelayaran di sekitar Selat Sunda ini menjadi
                            sangat padat.
                            Gambar di bawah ini merupakan traffic density yang ada di jalur pelayaran disekitar Selat
                            Sunda yang dipantau berdasarkan automatic identification system (AIS).
                        </p>
                        <figure style="text-align: center;">
                            <img src="/sinuratanting/img/sejarah/image2.png" alt="Traffic Density di Selat Sunda"
                                style="display: block; margin-left: auto; margin-right: auto; width: 80%;">
                            <figcaption
                                style="font-family: 'Times New Roman', Times, serif; color: black; text-align: center; margin-top: 10px;">
                                Gambar 2: Traffic density di sekitar Selat Sunda
                            </figcaption>
                        </figure>

                        <!-- Menambahkan gambar pemisah lalu lintas (TSS) -->
                        <p style="font-family: 'Times New Roman', Times, serif; color: black; text-align: justify;">
                            Untuk menjaga keselamatan pelayaran di selat sunda, maka perlu dibuatkan Pemisah Lalu Lintas
                            (Traffic Separation Scheme) sebagai alur pelayaran di kawasan Selat Sunda (Gambar di bawah)
                            yang berguna untuk mengatur lalu lintas perjalanan kapal. TSS ini diusulkan dan disahkan
                            oleh International Maritime Organization (IMO), dan sudah ditetapkan oleh Pemerintah
                            Indonesia melalui Keputusan Menteri KM. 130 Tahun 2020 tentang Penetapan Sistem Rute di
                            Selat Sunda. TSS dibuat untuk menyeragamkan arah dari kapal dalam suatu alur. Hal ini
                            biasanya diterapkan dalam perairan yang memiliki lalu lintas yang padat dan bertujuan untuk
                            mengurangi risiko tubrukan kapal.
                        </p>



                        <h4 class="mt-5">Kronologi Pembangunan VTS Merak</h4>
                        <hr class="w-25 mx-auto bg-primary mb-1">
                        <hr class="w-50 mx-auto bg-primary mt-0">
                        <p style="font-family: 'Times New Roman', Times, serif; color: black; text-align: justify;">
                            Tujuan dibangunnya VTS MERAK adalah untuk membantu Pelaut dalam penggunaan Alur selat sunda
                            maupun Pelabuhan masuk merak agar aman dan efesien, turut berkontribusi menjaga perlindungan
                            lingkungan laut, Membantu keselamatan pelayaran di wilayah perairan selat sunda,
                            berkontribusi pada keselamatan dan efisiensi navigasi.</p>
                        <p style="font-family: 'Times New Roman', Times, serif; color: black; text-align: justify;">
                            Rencana pengadaan VTS Merak dimulai dengan pelaksanaan Studi yang dilakukan JICA pada tahun
                            2002.
                            Yang tertuang dalam dokumen resmi JICA pada The Study for The Maritime Traffic Safety System
                            Development Plant in the Republic of Indonesia.
                            Salah satu point penting dalam study tersebut adalah pentingnya segera dibangun VTS untuk
                            mengatur padatnya kapal diselat sunda.
                            Direkomendasikan pula, secara teknis bahwa untuk lokasi pembangunan VTS adalah berlokasi
                            dekat dengan pelabuhan Penyeberangan Merak dan untuk Base stationnya dibangun dibukit Cipala
                            Merak.
                            Lokasi VTS Merak awalnya adalah lokasi kantor Dinas Transmigrasi yang saat ini Hak
                            kepemilikannya masih menjadi asset Pemerintah Daerah Provinsi Banten.
                        </p>
                        <figure style="text-align: center;">
                            <img src="/sinuratanting/img/sejarah/image3.png" alt="Traffic Density di Selat Sunda"
                                style="display: block; margin-left: auto; margin-right: auto; width: 80%;">
                            <figcaption
                                style="font-family: 'Times New Roman', Times, serif; color: black; text-align: center; margin-top: 10px;">
                                Gambar 3: Lokasi VTS Merak th 2004 tampak masih terdapat bangunan Kantor Dinas
                                Transmigrasi Banten
                            </figcaption>
                        </figure>

                        <p style="font-family: 'Times New Roman', Times, serif; color: black; text-align: justify;">Pada
                            tahun 2010 Dilaksanakan Pembebasan Tanah untuk lokasi Pembangunan Gedung VTS Merak,
                            bersamaan dengan telah selesainya pembangunan Terminal Bus Merak yang baru.</p>
                        <figure style="text-align: center;">
                            <img src="/sinuratanting/img/sejarah/image4.png" alt="Traffic Density di Selat Sunda"
                                style="display: block; margin-left: auto; margin-right: auto; width: 80%;">
                            <figcaption
                                style="font-family: 'Times New Roman', Times, serif; color: black; text-align: center; margin-top: 10px;">
                                Gambar 4: Lokasi VTS Merak th 2010 tampak lokasi masih kosong bersebalahan dengan
                                terminal Bus Merak
                            </figcaption>
                        </figure>
                        <p style="font-family: 'Times New Roman', Times, serif; color: black; text-align: justify;">
                            Pelaksanaan pembangunan Gedung VTS Merak baru dimulai pada akhir tahun 2012 Direktorat
                            jenderal Perhubungan Laut Melaksanakan Project INDOSREP yaitu dibangunnya 20 stasiun Ship
                            Reporting System (SRS) dan Stasiun Vessel traffic Service (VTS) dimana salah satunya adalah
                            VTS Merak.
                            Pembangunan Gedung VTS Merak dibangun diatas lahan bekas Dinas Transmigrasi Banten yang
                            berada di jl Jl. Raya Merak Nomor 87 Mekarsari, Kota Cilegon, Banten, pada titik koordinat
                            05 55 34.98 S / 105 59 58.98 E tepatnya bersebelahan dengan Terminal Bus Merak Banten.
                            Hingga saat ini lokasi Gedung VTS Merak masih tercatat dalam asset milik Pemerintah Daerah
                            Provinsi Banten
                        </p>
                        <figure style="text-align: center;">
                            <img src="/sinuratanting/img/sejarah/image5.png" alt="Traffic Density di Selat Sunda"
                                style="display: block; margin-left: auto; margin-right: auto; width: 80%;">
                            <figcaption
                                style="font-family: 'Times New Roman', Times, serif; color: black; text-align: center; margin-top: 10px;">
                                Gambar 5: Lokasi dan Gedung VTS Merak yang baru selesai dibangun pada tahun 2013
                            </figcaption>
                        </figure>
                        <p style="font-family: 'Times New Roman', Times, serif; color: black; text-align: justify;">
                            VTS Merak mulai beroperasi pada tahun 2014 hingga saat ini, sebagai salah satu pendukung
                            penting dalam keselamatan dan keamanan pelayaran di Selat Sunda. VTS Merak telah dilengkapi
                            dengan perangkat dan peralatan canggih seperti Radar, AIS, CCTV, Radio Communication, dan
                            juga telah diawaki oleh personel yang handal dan berpengalaman.
                        </p>


                        <!-- Kontainer untuk gambar kanan dan kiri -->
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                            <!-- Gambar kiri -->
                            <img src="/sinuratanting/img/sejarah/image6.png" alt="Peralatan VTS Merak" style="width: 45%;">

                            <!-- Gambar kanan -->
                            <img src="/sinuratanting/img/sejarah/image7.png" alt="CCTV VTS Merak" style="width: 45%;">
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
