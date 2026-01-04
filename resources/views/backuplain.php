<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Website Kursus - Borneo Training Course</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Optional: Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root{
            --btc-primary:#0abab5;   /* Tiffany */
            --btc-dark:#2b4f92;      /* Navy */
            --btc-bg:#f9f9fb;
        }

        body{
            font-family:'Poppins', sans-serif;
            background: var(--btc-bg);
            color:#1f2937;
        }

        /* Navbar */
        .navbar-btc{
            backdrop-filter: blur(8px);
            background: rgba(255,255,255,.92);
            border-bottom: 1px solid rgba(15,23,42,.06);
        }
        .nav-link{
            font-weight:500;
            color:#334155 !important;
        }
        .nav-link:hover, .nav-link.active{
            color: var(--btc-primary) !important;
        }

        /* Buttons */
        .btn-btc{
            background: var(--btc-primary);
            border-color: var(--btc-primary);
            color:#fff;
            font-weight:600;
            box-shadow: 0 10px 18px rgba(10,186,181,.18);
        }
        .btn-btc:hover{
            background:#09a7a2;
            border-color:#09a7a2;
            color:#fff;
        }
        .btn-outline-btc{
            border-color: rgba(10,186,181,.35);
            color: var(--btc-primary);
            font-weight:600;
        }
        .btn-outline-btc:hover{
            background: rgba(10,186,181,.10);
            border-color: rgba(10,186,181,.35);
            color: var(--btc-primary);
        }

        /* Hero */
        .hero-wrap{
            position: relative;
            overflow:hidden;
            border-radius: 24px;
            background: linear-gradient(135deg, #fff 0%, #fef4e9 55%, #eaf8f7 100%);
            border: 1px solid rgba(15,23,42,.06);
        }
        .hero-shape{
            position:absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: rgba(10,186,181,.18);
            top:-120px;
            right:-120px;
            filter: blur(2px);
        }
        .hero-title{
            color: var(--btc-dark);
            letter-spacing: -.5px;
        }
        .hero-title .accent{
            color: var(--btc-primary);
        }
        .hero-img{
            border-radius: 18px;
            box-shadow: 0 18px 35px rgba(2,6,23,.12);
            object-fit: cover;
        }

        /* Sections */
        .section-title{
            color: var(--btc-dark);
            font-weight:700;
            letter-spacing:-.3px;
        }
        .section-subtitle{
            color:#64748b;
        }

        /* About card */
        .info-card{
            background:#fff;
            border: 1px solid rgba(15,23,42,.06);
            border-radius: 18px;
            box-shadow: 0 10px 22px rgba(2,6,23,.04);
        }
        .badge-soft{
            background: rgba(10,186,181,.12);
            color: var(--btc-primary);
            border: 1px solid rgba(10,186,181,.18);
            font-weight:600;
        }

        /* Program cards */
        .program-card{
            background:#fff;
            border: 1px solid rgba(15,23,42,.06);
            border-radius: 16px;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            height: 100%;
        }
        .program-card:hover{
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(2,6,23,.10);
            border-color: rgba(10,186,181,.25);
        }
        .program-icon{
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            background: rgba(10,186,181,.12);
            color: var(--btc-primary);
            font-size: 22px;
        }

        /* Video banner */
        .video-banner{
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            min-height: 240px;
            background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            border: 1px solid rgba(15,23,42,.06);
        }
        .video-banner::before{
            content:"";
            position:absolute;
            inset:0;
            background: rgba(43,79,146,.72);
        }
        .video-banner > .content{
            position:relative;
            z-index:1;
        }
        .carousel .carousel-item img { height: 460px; object-fit: cover; }
        @media (max-width: 576px){
        .carousel .carousel-item img { height: 260px; }
        }

        /* Contact base box */
        /* Contact + Maps */
        .contact-card{
        background:#fff;
        border: 1px solid rgba(15,23,42,.06);
        border-radius: 18px;
        box-shadow: 0 10px 22px rgba(2,6,23,.04);
        }

        .contact-item{
        border: 1px solid rgba(15,23,42,.06);
        border-radius: 16px;
        background:#fff;
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        height: 100%;
        }
        .contact-item:hover{
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(2,6,23,.08);
        border-color: rgba(10,186,181,.22);
        }
        .contact-icon{
        width: 52px;
        height: 52px;
        border-radius: 999px;
        display:flex;
        align-items:center;
        justify-content:center;
        flex: 0 0 auto;
        color:#fff;
        }
        .icon-phone{ background: var(--btc-dark); }
        .icon-ig{ background: #E4405F; }
        .icon-mail{ background: var(--btc-primary); }
        .icon-map{ background: #28a745; }

        .contact-link{
            color: var(--btc-primary);
            text-decoration: none;
            font-weight: 600;
        }
        .contact-link:hover{
        text-decoration: underline;
        }

        /* WAJIB: biar teks panjang di dalam flex bisa wrap */
        .contact-item .flex-grow-1{
        min-width: 0;
        }

        /* biar email/alamat panjang turun baris, bukan nyelonong keluar */
        .contact-link{
        display: inline-block;
        max-width: 100%;
        overflow-wrap: anywhere;   /* paling efektif untuk email panjang */
        word-break: break-word;    /* fallback */
        line-height: 1.3;
        }


        .map-wrap{
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid rgba(15,23,42,.06);
        box-shadow: 0 10px 22px rgba(2,6,23,.04);
        }


        /* Footer */
        footer{
            color:#64748b;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-btc sticky-top">
    <div class="container py-2">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <img src="{{ asset('assets/images/logoBTC.png') }}" alt="BTC Logo" style="height:42px; width:auto;">
            <span class="fw-bold" style="color: var(--btc-dark);">Borneo Training Course</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBTC" aria-controls="navBTC" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navBTC">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#program">Program</a></li>
                <li class="nav-item"><a class="nav-link" href="#maps">Maps</a></li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a href="{{ route('auth') }}" class="btn btn-btc px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section id="home" class="py-4 py-lg-5">
    <div class="container">
        <div class="hero-wrap p-4 p-lg-5">
            <div class="hero-shape"></div>

            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="d-inline-flex align-items-center gap-2 mb-3">
                        <span class="badge badge-soft rounded-pill px-3 py-2">
                            <i class="bi bi-stars me-1"></i> Kursus Komputer & Pelatihan Kerja
                        </span>
                    </div>

                    <h1 class="display-6 fw-bold hero-title mb-3">
                        Kursus Komputer & Pelatihan Kerja <span class="accent">Terakreditasi</span>
                    </h1>

                    <p class="section-subtitle mb-4">
                        Program belajar terstruktur untuk kebutuhan kerja: Office, desain, hingga keterampilan digital. Dibimbing instruktur berpengalaman dengan materi aplikatif.
                    </p>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <a id="btnDaftarWa" class="btn btn-btc btn-lg px-4" href="#" target="_blank" rel="noopener">
                            Daftar Sekarang <i class="bi bi-whatsapp ms-1"></i>
                        </a>
                        <!--<a href="#about" class="btn btn-outline-btc btn-lg px-4">
                            Lihat Profil <i class="bi bi-info-circle ms-1"></i>
                        </a>-->
                    </div>

                    <div class="mt-4 d-flex gap-4 flex-wrap">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check" style="color: var(--btc-primary);"></i>
                            <small class="text-secondary">Legalitas jelas</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-mortarboard" style="color: var(--btc-primary);"></i>
                            <small class="text-secondary">Kurikulum siap kerja</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-people" style="color: var(--btc-primary);"></i>
                            <small class="text-secondary">Mentoring</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <img
                        src="{{ asset('assets/images/foto1.jpg') }}"
                        alt="Kegiatan pelatihan"
                        class="img-fluid hero-img w-100"
                        style="max-height: 420px;"
                    />
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-5">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6 order-2 order-lg-1">
                <div class="info-card p-4 p-lg-5">
                    <h2 class="section-title mb-2">Tentang Kami</h2>
                    <p class="section-subtitle mb-4">
                        LPK Build Tech Borneo (Borneo Training Course | BTC) merupakan Lembaga Pelatihan Kerja di Kalimantan Selatan yang berfokus pada pelatihan komputer dan peningkatan kompetensi kerja.
                    </p>

                    <div class="row g-3">
                        <div class="col-12">
                            <div class="p-3 rounded-4" style="background: rgba(10,186,181,.08); border: 1px solid rgba(10,186,181,.14);">
                                <div class="fw-semibold" style="color: var(--btc-dark);">
                                    <i class="bi bi-file-earmark-text me-1" style="color: var(--btc-primary);"></i>
                                    Legalitas & Perizinan
                                </div>
                                <div class="text-secondary small mt-1">
                                    <div><strong>Disnaker:</strong> 503/001-PM/LPK-X/DPMPTSP/2021</div>
                                    <div><strong>Disdik:</strong> 400.3.3.2/8968/PAUDNI/DIPENDIK/2023</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--<div class="mt-4 d-flex flex-column flex-sm-row gap-2">
                        <a href="#program" class="btn btn-btc px-4">
                            Lihat Program <i class="bi bi-grid-3x3-gap ms-1"></i>
                        </a>
                        <a href="{{ route('auth') }}" class="btn btn-outline-btc px-4">
                            Masuk Akun <i class="bi bi-box-arrow-in-right ms-1"></i>
                        </a>
                    </div>-->
                </div>
            </div>

            <!--<div class="col-lg-6 order-1 order-lg-2">
                <img
                    src="{{ asset('assets/images/foto2.jpg') }}"
                    alt="Foto pelatihan"
                    class="img-fluid hero-img w-100"
                    style="max-height: 460px;"
                >
            </div> -->

            <div class="col-lg-6 order-1 order-lg-2">
                <div id="aboutCarousel" class="carousel slide hero-img w-100"
                    data-bs-ride="carousel"
                    data-bs-interval="3500"
                    data-bs-touch="true">

                    <!-- Indicators (titik) -->
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>

                    <!-- Slides -->
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('assets/images/foto4.jpg') }}"
                                class="img-fluid hero-img w-100"
                                alt="Foto pelatihan 1"
                                style="height:380px; object-fit:cover;">
                        </div>

                        <div class="carousel-item">
                            <img src="{{ asset('assets/images/foto2.jpg') }}"
                                class="img-fluid hero-img w-100"
                                alt="Foto pelatihan 2"
                                style="height:380px; object-fit:cover;">
                        </div>

                        <div class="carousel-item">
                            <img src="{{ asset('assets/images/foto3.jpg') }}"
                                class="img-fluid hero-img w-100"
                                alt="Foto pelatihan 3"
                                style="height:380px; object-fit:cover;">
                        </div>
                    </div>

                    <!-- Controls (panah) -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#aboutCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#aboutCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>


        </div>
    </div>
</section>

<!-- PROGRAM -->
<section id="program" class="py-5">
    <div class="container">
        <div class="text-center mb-4 mb-lg-5">
            <h2 class="section-title mb-2">PROGRAM KURSUS</h2>
            <p class="section-subtitle mb-0">Pilih program yang sesuai kebutuhan. Semua dirancang berbasis praktik.</p>
        </div>

        <div class="row g-3 g-lg-4">
            <!-- Card 1 -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="program-card p-4">
                    <div class="program-icon mb-3"><i class="bi bi-file-earmark-spreadsheet"></i></div>
                    <div class="fw-semibold" style="color: var(--btc-dark);">Aplikasi Perkantoran</div>
                    <div class="text-secondary small mt-2">
                    Mempelajari <strong>Microsoft Word, Excel, PowerPoint</strong> untuk kebutuhan kerja.</div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="program-card p-4">
                    <div class="program-icon mb-3"><i class="bi bi-palette"></i></div>
                    <div class="fw-semibold" style="color: var(--btc-dark);">Desain Grafis</div>
                    <div class="text-secondary small mt-2">Mempelajari Aplikasi desain seperti <strong>CorelDraw / Adobe Illustrator</strong> serta <strong>Adobe Photoshop</strong></div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="program-card p-4">
                    <div class="program-icon mb-3"><i class="bi bi-camera-video"></i></div>
                    <div class="fw-semibold" style="color: var(--btc-dark);">Video Editing</div>
                    <div class="text-secondary small mt-2">Mempelajari pengolahan video menggunakan
                        <strong>Adobe Premiere Pro, After Effect</strong> dan lainnya.
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="program-card p-4">
                    <div class="program-icon mb-3"><i class="bi bi-graph-up-arrow"></i></div>
                    <div class="fw-semibold" style="color: var(--btc-dark);">Komputer Akuntansi</div>
                    <div class="text-secondary small mt-2">Mempelajari metode penggunaan aplikasi pengolah data keuangan seperti 
                        <strong>MYOB, Accurate, </strong> dan lainnya.</div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="program-card p-4">
                    <div class="program-icon mb-3"><i class="bi bi-laptop"></i></div>
                    <div class="fw-semibold" style="color: var(--btc-dark);">Programming</div>
                    <div class="text-secondary small mt-2">Mempelajari pengembangan aplikasi berbasis <strong>Desktop, Web,</strong>
                     hingga <strong>Mobile</strong></div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="program-card p-4">
                    <div class="program-icon mb-3"><i class="bi bi-tools"></i></div>
                    <div class="fw-semibold" style="color: var(--btc-dark);">Teknik Komputer Jaringan</div>
                    <div class="text-secondary small mt-2">Dasar desain, layout, dan produksi konten kreatif.</div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="program-card p-4">
                    <div class="program-icon mb-3"><i class="bi bi-file-earmark-spreadsheet"></i></div>
                    <div class="fw-semibold" style="color: var(--btc-dark);">Desain Arsitektur</div>
                    <div class="text-secondary small mt-2">Mempelajari aplikasi pengolah desain 3 (tiga) dimensi seperti 
                        <strong>AutoCAD, Sketchup, REVIT, Lumion</strong> dan lainnya.</div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="program-card p-4">
                    <div class="program-icon mb-3"><i class="bi bi-robot"></i></div>
                    <div class="fw-semibold" style="color: var(--btc-dark);">Internet of Things</div>
                    <div class="text-secondary small mt-2">Mempelajari pembuatan sistem perangkat pintar berbasis <strong>sensor dan mikrokontroler</strong> untuk monitoring dan kontrol real-time.</div>
                </div>
            </div>
        </div>

        <!-- Optional: CTA -->
        <div class="text-center mt-4">
            <!--<a href="#" class="btn btn-btc px-4">
                Lihat Semua Program <i class="bi bi-arrow-right ms-1"></i>
            </a>-->
        </div>
    </div>
    
</section>

<!-- VIDEO TOUR -->
<section id="contact" class="py-5" style="background-color:#f8f9fa;">
  <div class="container">
    <div class="text-center mb-4 mb-lg-5">
      <h2 class="section-title mb-2">KONTAK</h2>
      <p class="section-subtitle mb-0">Hubungi kami untuk info pendaftaran dan jadwal.</p>
    </div>

    <!-- Contact Box -->
    <div class="contact-card p-3 p-md-4 p-lg-5">
      <div class="row g-3 g-lg-4">
        <!-- Telepon -->
        <div class="col-12 col-md-6 col-lg-3">
          <div class="contact-item p-3 p-lg-4">
            <div class="d-flex align-items-start gap-3">
              <div class="contact-icon icon-phone">
                <i class="bi bi-telephone" style="font-size: 22px;"></i>
              </div>
              <div class="flex-grow-1">
                <div class="fw-bold mb-1" style="color:#111827;">Telepon</div>
                <a class="contact-link" href="tel:+628977800403">+62 897 7800 403</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Instagram -->
        <div class="col-12 col-md-6 col-lg-3">
          <div class="contact-item p-3 p-lg-4">
            <div class="d-flex align-items-start gap-3">
              <div class="contact-icon icon-ig">
                <i class="bi bi-instagram" style="font-size: 22px;"></i>
              </div>
              <div class="flex-grow-1">
                <div class="fw-bold mb-1" style="color:#111827;">Instagram</div>
                <a class="contact-link" href="https://www.instagram.com/borneotrainingcourse/" target="_blank" rel="noopener">
                  borneotrainingcourse
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Email -->
        <div class="col-12 col-md-6 col-lg-3">
          <div class="contact-item p-3 p-lg-4">
            <div class="d-flex align-items-start gap-3">
              <div class="contact-icon icon-mail">
                <i class="bi bi-envelope" style="font-size: 22px;"></i>
              </div>
              <div class="flex-grow-1">
                <div class="fw-bold mb-1" style="color:#111827;">Email</div>
                <a class="contact-link" href="mailto:borneotrainingcourse@gmail.com">
                  borneotrainingcourse@gmail.com
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Alamat -->
        <div id="maps" class="col-12 col-md-6 col-lg-3">
          <div class="contact-item p-3 p-lg-4">
            <div class="d-flex align-items-start gap-3">
              <div class="contact-icon icon-map">
                <i class="bi bi-geo-alt" style="font-size: 22px;"></i>
              </div>
              <div class="flex-grow-1">
                <div class="fw-bold mb-1" style="color:#111827;">Alamat</div>
                <a class="contact-link" href="https://goo.gl/maps/zUszcpmSEpwPHTrn6" target="_blank" rel="noopener">
                  Jl. Brigjend H. Hasan Basry Komplek Kayutangi 2 Jalur 1 No. 12/75 RT 16, Kota Banjarmasin 70124
                </a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Maps -->
    <div id="maps" class="mt-4 mt-lg-5">
      <div class="text-center mb-3">
        <h3 class="section-title mb-1" style="font-size: 22px;">Lokasi di Maps</h3>
        <p class="section-subtitle mb-0">Klik alamat untuk membuka Google Maps.</p>
      </div>

      <div class="map-wrap">
        <div class="ratio ratio-21x9">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.2319142066212!2d114.58653761416915!3d-3.2926463420324774!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de4236b051283a7%3A0x1ab4f43b0049a7af!2sBorneo%20Training%20Course%20%7C%20BTC%20(Kursus%20Komputer%20Banjarmasin)!5e0!3m2!1sid!2sid!4v1634402815088!5m2!1sid!2sid"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- FOOTER -->
<footer class="py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="small">
                © {{ date('Y') }} Borneo Training Course. All rights reserved.
            </div>
            <div class="small">
                <span class="me-2">Kontak:</span>
                <a class="text-decoration-none" href="#" style="color: var(--btc-primary);">WhatsApp</a>
                <span class="mx-2">•</span>
                <a class="text-decoration-none" href="#" style="color: var(--btc-primary);">Instagram</a>
            </div>
        </div>
    </div>
</footer>

<!-- MODAL: Video Tour -->
<div class="modal fade" id="tourModal" tabindex="-1" aria-labelledby="tourModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header">
                <h5 class="modal-title" id="tourModalLabel">Video Tour BTC</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Ganti src ke video kamu (YouTube embed / local video) -->
                <div class="ratio ratio-16x9">
                    <iframe
                        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                        title="Video Tour"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
                <p class="text-secondary small mt-3 mb-0">
                    Jika kamu pakai video lokal: ganti iframe dengan tag &lt;video controls&gt;.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Active nav link on click (simple)
    document.querySelectorAll('.nav-link').forEach(a => {
        a.addEventListener('click', () => {
            document.querySelectorAll('.nav-link').forEach(x => x.classList.remove('active'));
            a.classList.add('active');
        });
    });
</script>
<script>
  (function () {
    const phone = "628977800403";
    const msg = [
      "Halo BTC, saya ingin daftar kursus.",
      "Mohon info jadwal, biaya, dan cara daftarnya.",
      "Saya lihat dari halaman website."
    ].join(" ");

    const url = "https://wa.me/" + phone + "?text=" + encodeURIComponent(msg);
    const btn = document.getElementById("btnDaftarWa");
    if (btn) btn.href = url;
  })();
</script>

</body>
</html>
