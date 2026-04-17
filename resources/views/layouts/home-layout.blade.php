<!DOCTYPE html>
<html lang="en">

<style>
    /* ===============================
   PREMIUM FUTURISTIC FOOTER
================================= */

.premium-footer{
    background: linear-gradient(135deg,#0f172a,#1e293b,#312e81);
    color:#fff;
    padding:90px 0 30px;
    position:relative;
    overflow:hidden;
}

.footer-blob{
    position:absolute;
    border-radius:50%;
    filter:blur(100px);
    opacity:.25;
}

.footer-blob-1{
    width:300px;
    height:300px;
    background:#4f46e5;
    top:-100px;
    left:-100px;
}

.footer-blob-2{
    width:250px;
    height:250px;
    background:#06b6d4;
    bottom:-50px;
    right:-50px;
}

.footer-brand-card{
    background:rgba(255,255,255,0.08);
    padding:30px;
    border-radius:24px;
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.12);
}

.footer-logo{
    font-size:30px;
    font-weight:800;
    color:#fff;
    text-decoration:none;
    display:block;
    margin-bottom:20px;
}

.footer-desc{
    color:#cbd5e1;
    margin-bottom:25px;
    line-height:1.8;
}

.footer-contact p{
    margin-bottom:12px;
    color:#dbeafe;
}

.footer-contact i{
    color:#06b6d4;
    margin-right:10px;
}

.footer-title{
    font-size:20px;
    font-weight:700;
    margin-bottom:25px;
    color:#fff;
}

.footer-links{
    list-style:none;
    padding:0;
}

.footer-links li{
    margin-bottom:14px;
}

.footer-links a{
    color:#cbd5e1;
    text-decoration:none;
    transition:.3s;
}

.footer-links a:hover{
    color:#06b6d4;
    padding-left:8px;
}

.footer-socials{
    margin-top:25px;
    display:flex;
    gap:15px;
}

.footer-socials a{
    width:45px;
    height:45px;
    background:rgba(255,255,255,0.1);
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    color:#fff;
    transition:.4s;
}

.footer-socials a:hover{
    background:linear-gradient(135deg,#4f46e5,#06b6d4);
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(79,70,229,.4);
}

.footer-tags{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
}

.footer-tags a{
    background:rgba(255,255,255,0.08);
    padding:10px 18px;
    border-radius:30px;
    color:#fff;
    text-decoration:none;
    transition:.3s;
    font-size:14px;
}

.footer-tags a:hover{
    background:linear-gradient(135deg,#4f46e5,#06b6d4);
    transform:translateY(-3px);
}

.footer-bottom{
    margin-top:60px;
    padding-top:30px;
    border-top:1px solid rgba(255,255,255,.1);
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    color:#94a3b8;
}

@media(max-width:768px){
    .footer-bottom{
        flex-direction:column;
        gap:10px;
        text-align:center;
    }
    
}
</style>
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $siteSettings->site_name }}</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <!-- CSS -->
    <link href="{{ asset('home-page/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('home-page/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('home-page/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('home-page/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('home-page/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('home-page/assets/css/main.css') }}" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="{{ asset('icon/icofont/css/icofont.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('icon/themify-icons/themify-icons.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Main CSS File -->
    <link href="home-page/assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page" style="background-color: #f2f6fd;">

    <!-- ======= Navbar ======= -->
    <header id="header" class="header fixed-top header-transparent">
        <div
            class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto me-xl-0">
                <h1 class="sitename">{{ $siteSettings->site_name }}</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ url('/about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('courses') }}">Katalog</a></li>
                    <li><a href="{{ url('/faqs') }}">FAQ</a></li>
                    <li><a href="{{ url('/contact') }}">Kontak</a></li>
                    <div class="d-flex flex-column d-xl-none">
                        @auth
                            @if (session('active_role') == 'student')
                                <a href="{{ url('/cart') }}" class="btn-cart">
                                    Keranjang
                                </a>
                            @endif
                            @if (session('active_role') == 'superadmin')
                                <a class="" href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                            @elseif (session('active_role') == 'admin')
                                <a class="" href="{{ route('admin.dashboard') }}">Dashboard</a>
                            @elseif (session('active_role') == 'instructor' && Auth::user()->instructorProfile?->application_status === 'approved')
                                <a class="" href="{{ route('instructor.dashboard') }}">Dashboard</a>
                            @elseif (session('active_role') == 'student')
                                <a class="" href="{{ route('student.dashboard') }}">Dashboard</a>
                            @endif
                        @endauth
                        @if (session('active_role') == 'student')
                            <div class="d-flex align-items-center gap-2 ms-3 py-2">
                                <i class="fa fa-diamond text-primary d-block f-40"></i>
                                <p class="mb-0 align-self-center text-primary">
                                    {{ number_format(Auth::user()->diamond_balance, 0, ',', '.') }}</p>
                            </div>
                        @endif
                        @guest
                            <a class="" href="{{ url('/login') }}">Login</a>
                        @endguest
                    </div>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <div class="d-flex align-items-center gap-2 d-none d-xl-flex">
                @auth
                    @if (session('active_role') == 'student')
                        {{-- <i class="fa fa-diamond text-primary d-block f-40"></i>
                        <p class="mb-0 align-self-center text-primary">
                            {{ number_format(Auth::user()->diamond_balance, 0, ',', '.') }}</p> --}}

                        {{-- <a href="{{ url('/cart') }}" class="btn-cart"
                            onmouseover="this.firstElementChild.style.color='#0d6efd'"
                            onmouseout="this.firstElementChild.style.color='black'">
                            <i class="bi bi-cart" style="font-size: 1.4rem; color: black;"></i>
                        </a> --}}
                    @endif

                    @if (session('active_role') == 'superadmin')
                        <a class="btn-getstarted ms-2" href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                    @elseif (session('active_role') == 'admin')
                        <a class="btn-getstarted ms-2" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @elseif (session('active_role') == 'instructor' && Auth::user()->instructorProfile?->application_status === 'approved')
                        <a class="btn-getstarted ms-2" href="{{ route('instructor.dashboard') }}">Dashboard</a>
                    @elseif (session('active_role') == 'student')
                        <a class="btn-getstarted ms-2" href="{{ route('student.dashboard') }}">Dashboard</a>
                    @endif
                @endauth
                @guest
                    <a class="btn-getstarted ms-2" href="{{ url('/login') }}">Login</a>
                @endguest

            </div>
        </div>
    </header>
    <!-- End Navbar -->

    <!-- ======= Main Content ======= -->
    <main class="main">
        @yield('content')
    </main>

    <!-- ======= Footer ======= -->
    <!-- PREMIUM FUTURISTIC FOOTER -->
<footer id="footer" class="premium-footer position-relative overflow-hidden">

    <!-- Background Glow -->
    <div class="footer-blob footer-blob-1"></div>
    <div class="footer-blob footer-blob-2"></div>

    <div class="container position-relative">

        <div class="row gy-5 footer-main">

            <!-- BRAND -->
            <div class="col-lg-4 col-md-12">
                <div class="footer-brand-card">
                    <a href="{{ url('/') }}" class="footer-logo">
                        {{ $siteSettings->site_name }}
                    </a>

                    <p class="footer-desc">
                        Platform pembelajaran modern untuk membantu kamu berkembang lebih cepat,
                        belajar lebih efektif, dan mencapai kesuksesan di era digital.
                    </p>

                    <div class="footer-contact">
                        <p><i class="bi bi-buildings"></i> {{ $siteSettings->company_name }}</p>
                        <p><i class="bi bi-geo-alt"></i> {{ $siteSettings->address }}</p>
                        <p><i class="bi bi-telephone"></i> {{ $siteSettings->phone }}</p>
                        <p><i class="bi bi-envelope"></i> {{ $siteSettings->email ?? 'info@example.com' }}</p>
                    </div>

                    <div class="footer-socials">
                        @if ($siteSettings->twitter_url && $siteSettings->twitter_url !== '#')
                            <a href="{{ $siteSettings->twitter_url }}" target="_blank"><i class="bi bi-twitter-x"></i></a>
                        @endif

                        @if ($siteSettings->facebook_url && $siteSettings->facebook_url !== '#')
                            <a href="{{ $siteSettings->facebook_url }}" target="_blank"><i class="bi bi-facebook"></i></a>
                        @endif

                        @if ($siteSettings->instagram_url && $siteSettings->instagram_url !== '#')
                            <a href="{{ $siteSettings->instagram_url }}" target="_blank"><i class="bi bi-instagram"></i></a>
                        @endif

                        @if ($siteSettings->youtube_url && $siteSettings->youtube_url !== '#')
                            <a href="{{ $siteSettings->youtube_url }}" target="_blank"><i class="bi bi-youtube"></i></a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="col-lg-2 col-md-6">
                <h4 class="footer-title">Navigasi</h4>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/#services') }}">Layanan</a></li>
                    <li><a href="{{ url('/#pricing') }}">Kursus</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>

            <!-- ABOUT -->
            <div class="col-lg-2 col-md-6">
                <h4 class="footer-title">Tentang</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/#testimonials') }}">Testimoni</a></li>
                    <li><a href="{{ route('faqs') }}">FAQ</a></li>
                </ul>
            </div>

            <!-- KATEGORI -->
            <div class="col-lg-4 col-md-12">
                <h4 class="footer-title">Kategori Kursus</h4>

                <div class="footer-tags">
                    @if (isset($footerCategories))
                        @foreach ($footerCategories as $category)
                            <a href="{{ route('courses', ['categories[]' => $category->id]) }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>

        <!-- COPYRIGHT -->
        <div class="footer-bottom">
            <p>
                © {{ date('Y') }}
                <strong>{{ $siteSettings->site_name }}</strong>.
                All Rights Reserved.
            </p>

            <span>
                Crafted with ❤️ Premium LMS Experience
            </span>
        </div>

    </div>

</footer>   
    <!-- End Footer -->

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('home-page/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('home-page/assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('home-page/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('home-page/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('home-page/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('home-page/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>


    <script>
        // Cek jika timezone belum diatur di session storage browser
        if (!sessionStorage.getItem('timezone_set')) {
            const userTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
            const token = document.querySelector('meta[name="csrf-token"]').content;

            // Kirim timezone ke server menggunakan Fetch API
            fetch('/set-timezone', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token // Gunakan token dari meta tag
                },
                body: JSON.stringify({
                    timezone: userTimezone
                })
            }).then(response => {
                if (response.ok) {
                    // Tandai bahwa timezone sudah diatur agar tidak dikirim berulang kali
                    sessionStorage.setItem('timezone_set', 'true');
                } else if (response.status === 419) {
                    // CSRF token mismatch, refresh token and try again
                    refreshCsrfToken().then(newToken => {
                        fetch('/set-timezone', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': newToken
                            },
                            body: JSON.stringify({
                                timezone: userTimezone
                            })
                        }).then(() => {
                            sessionStorage.setItem('timezone_set', 'true');
                        });
                    });
                }
            }).catch(error => {
                console.error('Error setting timezone:', error);
            });
        }
    </script>

    <!-- Tombol WhatsApp Ikon + Teks -->
    <a href="https://wa.me/6285174323714" target="_blank"
        style="
            position: fixed;
            bottom: 50px;
            right: 50px;
            z-index: 9999;
            background-color: #128C7E;
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            text-decoration: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        "
        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">

        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp"
            style="width: 28px; height: 28px;">

        WhatsApp
    </a>

</body>

<!-- Main JS File -->
<script src="{{ asset('home-page/assets/js/main.js') }}"></script>

<!-- CSRF protection -->
<script type="text/javascript" src="{{ asset('js/csrf-refresh.js') }}"></script>

<!-- Tambah di sini -->
@stack('scripts')



</html>
