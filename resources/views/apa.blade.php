<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Website Kursus - Borneo Training Course</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    
    <style>
        /* Styling dasar sesuai desain gambar */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0; padding: 0;
            background: #f9f9fb;
            color: #333;
        }
        a { text-decoration: none; }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            background: white;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        }
        .navbar .logo {
            font-weight: 700;
            font-size: 24px;
            color: #2b4f92;
            display: flex;
            align-items: center;
        }
        .navbar .logo img {
            height: 40px;
            margin-right: 10px;
        }
        .navbar ul {
            list-style: none;
            display: flex;
            gap: 25px;
            margin: 0; padding: 0;
            align-items: center;
        }
        .navbar ul li a {
            color: #555;
            font-weight: 500;
            font-size: 16px;
            transition: color 0.3s ease;
        }
        .navbar ul li a:hover {
            color: #0abab5;;
        }
        .btn-primary {
            background: #4AAEE0;
            color: white;
            padding: 10px 22px;
            border-radius: 4px;
            font-weight: 600;
            box-shadow: 0 5px 10px #ea6c3daa;
            transition: background 0.3s ease;
        }
        .btn-primary:hover {
            background: #1aa29eff;
            box-shadow: 0 5px 12px #0abab5;
        }

        /* Hero Section */
        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 40px 60px;
            background: #fef4e9;
            position: relative;
        }
        .hero-text {
            max-width: 30%;
        }
        .hero-text h1 {
            font-size: 40px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }
        .hero-text h1 .orange {
            color: #0abab5;      /* Tiffany Blue */
            font-style: bold;
        }

        .hero-text p {
            color: #777;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .hero-text .btn-primary {
            margin-top: 10px;
            display: inline-block;
        }
        .hero-img {
            max-width: 40%;
            position: relative;
        }
        .hero-img img {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }
        /* Adding background shapes */
        .hero .shape {
            position: absolute;
            border-radius: 50%;
            background: #0abab5;
            opacity: 0.3;
            z-index: 0;
        }
        .shape1 {
            width: 250px;
            height: 250px;
            top: 40px;
            left: 300px;
        }

        /* About Section */
        .about {
            display: flex;
            justify-content: space-between;
            padding: 60px 60px;
            align-items: center;
            background: white;
        }
        .about-text {
            width: 50%;
        }
        .about-text h2 {
            font-weight: 700;
            color: #2b4f92;
            font-size: 28px;
            margin-bottom: 15px;
        }
        .about-text p {
            color: #555;
            line-height: 1.5;
            margin-bottom: 30px;
        }
        .key-points {
            display: flex;
            gap: 30px;
            margin-bottom: 20px;
        }
        .key-point {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .key-point-icon {
            color: #0abab5;
            font-weight: 700;
            font-size: 24px;
        }
        .key-point-text {
            color: #666;
        }
        .about-button {
            margin-top: 25px;
        }
        .about-button a {
            padding: 12px 28px;
            background: #0abab5;
            color: white;
            border-radius: 4px;
            font-weight: 600;
            box-shadow: 0 5px 10px #ea6c3daa;
            transition: background 0.3s ease;
        }
        .about-button a:hover {
            background: #0abab5;
        }

        /* About Image */
        .about-img {
            width: 40%;
        }
        .about-img img {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        /* Services Section */
        .services {
            padding: 60px;
            background: #f9f9fb;
        }
        .services h2 {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: #2b4f92;
            margin-bottom: 40px;
        }
        .service-cards {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .service-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 220px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            text-align: center;
            transition: box-shadow 0.3s ease;
        }
        .service-card:hover {
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }
        .service-icon {
            font-size: 36px;
            color: #ea6c3d;
            margin-bottom: 16px;
        }
        .service-title {
            font-weight: 600;
            margin-bottom: 12px;
            color: #2b4f92;
            font-size: 18px;
        }
        .service-desc {
            font-size: 14px;
            color: #666;
        }

        /* Video Tour Section */
        .video-tour {
            background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1350&q=80') no-repeat center center/cover;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 40px;
            position: relative;
            border-radius: 12px;
        }
        .video-tour .overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(43, 79, 146, 0.7);
            border-radius: 12px;
        }
        .video-tour-content {
            position: relative;
            color: white;
            text-align: center;
            z-index: 1;
            font-weight: 600;
        }
        .video-tour button {
            margin-top: 15px;
            background: #ea6c3d;
            border: none;
            padding: 10px 24px;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 5px 10px #ea6c3daa;
            transition: background 0.3s ease;
        }
        .video-tour button:hover {
            background: #d45525;
        }

        /* Responsive */
        @media(max-width: 992px) {
            .hero, .about {
                flex-direction: column;
                padding: 40px 20px;
            }
            .hero-text, .about-text, .about-img, .hero-img {
                max-width: 100%;
                width: 100%;
                text-align: center;
            }
            .hero-img img, .about-img img {
                margin-top: 20px;
            }
            .service-cards {
                flex-direction: column;
                align-items: center;
            }
        }

    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <img src="assets/images/logoBTC.png" class="logo" alt="BTC Logo" style="max-width: 150px; height: auto;" />
        </div>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Courses</a></li>
            <li><a href="#">Teacher</a></li>
            <li><a href="#">Shop</a></li>
        </ul>
        <a href="{{ route('auth') }}" class="btn-primary">Login</a>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-text">
            <h1><strong class="orange">Kursus & Pelatihan Komputer</strong>
            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text.</p>
            <a href="#" class="btn-primary">Daftar Sekarang</a>
        </div>
        <div class="hero-img">
            <img src="assets/images/foto1.jpg" alt="foto pelatihan"/>
        </div>
    </section>

    <!-- About Section -->
    <section class="about">
        <div class="about-text">
            <h2>Tentang Kami</h2>
            <p>LPK Build Tech Borneo (Borneo Training Course | BTC) merupakan Lembaga Pelatihan Kerja di Kalsel yang berfokus pada bidang Pelatihan Komputer.</p>
            <p>Lembaga ini merupakan wujud kontribusi dalam pembangunan Sumber Daya Manusia (SDM) yang berkualitas di Kalimantan Selatan.</p>

            <div class="key-points">
                <div class="key-point">
                    <div class="key-point-text">
                        <strong>Nomor Izin Disnaker : 503/001-PM/LPK-X/DPMPTSP/2021<br>
Nomor Izin Disdik : 400.3.3.2/8968/PAUDNI/DIPENDIK/2023</strong>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="about-img">
            <img src="assets/images/foto1.jpg" alt="foto pelatihan lagi"/>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <h2>Creating a Lifelong Learning Best Community</h2>
        <div class="service-cards">
            <div class="service-card">
                <div class="service-icon">📚</div>
                <div class="service-title">Excel Online Coach</div>
                <div class="service-desc">Learn Excel with expert coaches at your convenience.</div>
            </div>
            <div class="service-card">
                <div class="service-icon">💡</div>
                <div class="service-title">Creative Minds</div>
                <div class="service-desc">Develop creativity with mentoring and workshops.</div>
            </div>
            <div class="service-card">
                <div class="service-icon">🎥</div>
                <div class="service-title">Video Tutorials</div>
                <div class="service-desc">Watch tutorials and improve your skills.</div>
            </div>
            <div class="service-card">
                <div class="service-icon">📖</div>
                <div class="service-title">Video Tutorials</div>
                <div class="service-desc">Learn latest trends with video guides and tutorials.</div>
            </div>
            <div class="service-card">
                <div class="service-icon">📚</div>
                <div class="service-title">Excel Online Coach</div>
                <div class="service-desc">Learn Excel with expert coaches at your convenience.</div>
            </div>
            <div class="service-card">
                <div class="service-icon">💡</div>
                <div class="service-title">Creative Minds</div>
                <div class="service-desc">Develop creativity with mentoring and workshops.</div>
            </div>
            <div class="service-card">
                <div class="service-icon">🎥</div>
                <div class="service-title">Video Tutorials</div>
                <div class="service-desc">Watch tutorials and improve your skills.</div>
            </div>
            <div class="service-card">
                <div class="service-icon">📖</div>
                <div class="service-title">Video Tutorials</div>
                <div class="service-desc">Learn latest trends with video guides and tutorials.</div>
            </div> 
        </div>
    </section>

    <!-- Video Tour Section -->
    <section class="video-tour">
        <div class="overlay"></div>
        <div class="video-tour-content">
            <h2>Discover the Campus Through a Video Tour</h2>
            <button>Discover More</button>
        </div>
    </section>

    

</body>
</html>
