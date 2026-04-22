@extends('layouts.home-layout')

@section('title', 'Wahana Edukasi')

@section('content')
        <!-- Hero Section -->
<!-- Hero Section -->
<section class="hero-full">

    <!-- BACKGROUND SLIDER -->
    <div class="hero-bg">
        <img src="{{ asset('assets/images/bc.jpg') }}" class="active">
        <img src="{{ asset('assets/images/bc1.jpg') }}">
        <img src="{{ asset('assets/images/bc2.png') }}">
    </div>

    <!-- GRADIENT EFFECT -->
    <div class="hero-gradient"></div>

    <!-- CONTENT -->
    <div class="hero-overlay-content">
        <div class="hero-box text-center">

            <h1 id="hero-title"></h1>
            <p id="hero-desc"></p>

            <div class="hero-btns">
                <a href="{{ route('courses') }}" class="btn-hero primary">Mulai Belajar</a>
                <a href="#" class="btn-hero glass">Explore</a>
            </div>

        </div>
    </div>

    <!-- DOT NAV -->
    <div class="hero-dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>

</section>

<style>
    /* ================= HERO ================= */
.hero-full {
    position: relative;
    height: 100vh;
    overflow: hidden;
}

/* BACKGROUND */
.hero-bg img {
    position: absolute;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;

    transform: scale(1.2);
    filter: brightness(0.9) contrast(1.1);

    transition: all 2s ease;
}

.hero-bg img.active {
    opacity: 1;
    transform: scale(1);
}

/* GRADIENT */
.hero-gradient {
    position: absolute;
    inset: 0;
    z-index: 1;

    background:
        radial-gradient(circle at 70% 30%, rgba(13,110,253,0.35), transparent 60%),
        linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.6));
}

/* CONTENT */
.hero-overlay-content {
    position: relative;
    z-index: 2;
    height: 100vh;

    display: flex;
    align-items: center;
    justify-content: center;
}

/* GLASS BOX */
.hero-box {
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.12);

    padding: 60px;
    border-radius: 25px;

    border: 1px solid rgba(255,255,255,0.2);

    box-shadow:
        0 20px 60px rgba(0,0,0,0.4),
        inset 0 0 20px rgba(255,255,255,0.1);

    color: #fff;
    max-width: 750px;

    opacity: 0;
    transform: translateY(60px);
    transition: 0.8s ease;
}

.hero-box.show {
    opacity: 1;
    transform: translateY(0);
}

/* TEXT */
.hero-box h1 {
    font-size: 58px;
    font-weight: 800;
    margin-bottom: 20px;
    letter-spacing: -1px;
}

.hero-box h1 span {
    color: #0d6efd;
}

.hero-box p {
    font-size: 19px;
    color: #e5e5e5;
    margin-bottom: 30px;
}

/* BUTTON */
.hero-btns {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn-hero {
    padding: 14px 34px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

/* PRIMARY BUTTON */
.btn-hero.primary {
    background: linear-gradient(45deg, #0d6efd, #4f8cff);
    color: #fff;
    border: none;

    box-shadow: 0 10px 30px rgba(13,110,253,0.5);
}

.btn-hero.primary:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 20px 45px rgba(13,110,253,0.7);
}

/* GLASS BUTTON */
.btn-hero.glass {
    background: rgba(255,255,255,0.15);
    color: #fff;

    border: 1px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(10px);

    box-shadow: 
        0 8px 25px rgba(0,0,0,0.2),
        inset 0 0 10px rgba(255,255,255,0.3);
}

.btn-hero.glass:hover {
    transform: translateY(-4px) scale(1.05);
    background: rgba(255,255,255,0.25);

    box-shadow: 
        0 15px 35px rgba(0,0,0,0.3),
        inset 0 0 15px rgba(255,255,255,0.4);
}

/* DOT NAV */
.hero-dots {
    position: absolute;
    bottom: 30px;
    width: 100%;
    text-align: center;
    z-index: 3;
}

.dot {
    width: 12px;
    height: 12px;
    margin: 6px;
    background: #fff;
    opacity: 0.3;
    border-radius: 50%;
    cursor: pointer;
    transition: 0.3s;
}

.dot.active {
    opacity: 1;
    transform: scale(1.5);
    box-shadow: 0 0 10px #fff;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .hero-box {
        padding: 30px;
    }

    .hero-box h1 {
        font-size: 36px;
    }

    .hero-box p {
        font-size: 16px;
    }
}
</style>

<script>
const images = document.querySelectorAll('.hero-bg img');
const dots = document.querySelectorAll('.dot');

const title = document.getElementById('hero-title');
const desc = document.getElementById('hero-desc');
const box = document.querySelector('.hero-box');

let index = 0;

const slides = [
    {
        title: "Bangun Masa Depanmu <br><span>Mulai Dari Sini</span>",
        desc: "Platform pembelajaran modern untuk meningkatkan skill dan kariermu."
    },
    {
        title: "Belajar Lebih Cepat <br><span>Dengan Teknologi</span>",
        desc: "Materi interaktif dan sistem belajar pintar berbasis digital."
    },
    {
        title: "Upgrade Skillmu <br><span>Tanpa Batas</span>",
        desc: "Akses belajar kapan saja dengan mentor profesional."
    }
];

function showSlide(i){
    images.forEach(img => img.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));

    images[i].classList.add('active');
    dots[i].classList.add('active');

    box.classList.remove('show');

    setTimeout(()=>{
        title.innerHTML = slides[i].title;
        desc.innerHTML = slides[i].desc;
        box.classList.add('show');
    }, 300);
}

/* AUTO */
setInterval(()=>{
    index = (index + 1) % slides.length;
    showSlide(index);
}, 5000);

/* CLICK */
dots.forEach((dot,i)=>{
    dot.addEventListener('click', ()=>{
        index = i;
        showSlide(index);
    });
});

/* INIT */
showSlide(index);
</script>
    <!-- Features Section -->
    <!-- /Features Section -->

    <!-- Features Cards Section -->
    <!-- /Features Cards Section -->

    <!-- Features 2 Section -->
    <!-- /Features 2 Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row content justify-content-center align-items-center position-relative">
        <div class="col-lg-8 mx-auto text-center">
            <h2 class="display-4 mb-4">Kenali Lebih Dekat {{ $siteSettings->site_name }}</h2>
            <p class="mb-4">Pelajari bagaimana kami membantu ribuan pelajar dan profesional meningkatkan keterampilan melalui kursus berkualitas dan mentor berpengalaman.</p>
            <a href="/about" class="btn btn-cta">Tentang Kami</a>
        </div>

        <!-- Background Shapes -->
        <div class="shape shape-1">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M47.1,-57.1C59.9,-45.6,68.5,-28.9,71.4,-10.9C74.2,7.1,71.3,26.3,61.5,41.1C51.7,55.9,35,66.2,16.9,69.2C-1.3,72.2,-21,67.8,-36.9,57.9C-52.8,48,-64.9,32.6,-69.1,15.1C-73.3,-2.4,-69.5,-22,-59.4,-37.1C-49.3,-52.2,-32.8,-62.9,-15.7,-64.9C1.5,-67,34.3,-68.5,47.1,-57.1Z" transform="translate(100 100)"></path>
            </svg>
        </div>

        <div class="shape shape-2">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M41.3,-49.1C54.4,-39.3,66.6,-27.2,71.1,-12.1C75.6,3,72.4,20.9,63.3,34.4C54.2,47.9,39.2,56.9,23.2,62.3C7.1,67.7,-10,69.4,-24.8,64.1C-39.7,58.8,-52.3,46.5,-60.1,31.5C-67.9,16.4,-70.9,-1.4,-66.3,-16.6C-61.8,-31.8,-49.7,-44.3,-36.3,-54C-22.9,-63.7,-8.2,-70.6,3.6,-75.1C15.4,-79.6,28.2,-58.9,41.3,-49.1Z" transform="translate(100 100)"></path>
            </svg>
        </div>

        <!-- Dot Patterns -->
        <div class="dots dots-1">
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <pattern id="dot-pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                <circle cx="2" cy="2" r="2" fill="currentColor"></circle>
            </pattern>
            <rect width="100" height="100" fill="url(#dot-pattern)"></rect>
            </svg>
        </div>

        <div class="dots dots-2">
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <pattern id="dot-pattern-2" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                <circle cx="2" cy="2" r="2" fill="currentColor"></circle>
            </pattern>
            <rect width="100" height="100" fill="url(#dot-pattern-2)"></rect>
            </svg>
        </div>

        <div class="shape shape-3">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M43.3,-57.1C57.4,-46.5,71.1,-32.6,75.3,-16.2C79.5,0.2,74.2,19.1,65.1,35.3C56,51.5,43.1,65,27.4,71.7C11.7,78.4,-6.8,78.3,-23.9,72.4C-41,66.5,-56.7,54.8,-65.4,39.2C-74.1,23.6,-75.8,4,-71.7,-13.2C-67.6,-30.4,-57.7,-45.2,-44.3,-56.1C-30.9,-67,-15.5,-74,0.7,-74.9C16.8,-75.8,33.7,-70.7,43.3,-57.1Z" transform="translate(100 100)"></path>
            </svg>
        </div>
        </div>

    </div>

    </section><!-- /Call To Action Section -->


    <!-- Services Section -->
    <section id="services" class="services section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Layanan Kami</h2>
          <p>Kami siap membantu kamu dengan berbagai layanan terbaik yang bikin proses belajar dan berkembang jadi lebih mudah dan menyenangkan.</p>
        </div><!-- End Section Title -->
  
        <div class="container" data-aos="fade-up" data-aos-delay="100">
  
          <div class="row g-4">
  
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                  <i class="bi bi-activity"></i>
                </div>
                <div>
                  <h3>Pelatihan Interaktif</h3>
                  <p>Belajar jadi lebih seru dengan materi interaktif yang gampang dipahami dan bisa langsung dipraktikkan.</p>
                  <a href="{{ route('services.detail') }}#pelatihan-interaktif" class="read-more">Selengkapnya<i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </div><!-- End Service Card -->
  
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
              <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                  <i class="bi bi-diagram-3"></i>
                </div>
                <div>
                  <h3>Kelas Beragam</h3>
                  <p>Tersedia berbagai topik mulai dari coding, desain, sampai pengembangan diri. Pilih yang sesuai minatmu.</p>
                  <a href="{{ route('services.detail') }}#kelas-beragam" class="read-more">Selengkapnya<i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </div><!-- End Service Card -->
  
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
              <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                  <i class="bi bi-easel"></i>
                </div>
                <div>
                  <h3>Materi Up-to-Date</h3>
                  <p>Kami selalu update materi supaya kamu belajar hal-hal terbaru dan relevan dengan industri.</p>
                  <a href="{{ route('services.detail') }}#materi-up-to-date" class="read-more">Selengkapnya<i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </div><!-- End Service Card -->
  
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
              <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                  <i class="bi bi-clipboard-data"></i>
                </div>
                <div>
                  <h3>Evaluasi & Sertifikat</h3>
                  <p>Dapatkan evaluasi pembelajaran dan sertifikat sebagai bukti kemampuanmu setelah menyelesaikan kelas.</p>
                  <a href="{{ route('services.detail') }}#evaluasi-sertifikat" class="read-more">Read More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </div><!-- End Service Card -->
  
          </div>
  
        </div>
  
      </section><!-- /Services Section -->  

<!-- Pricing Section -->
<section id="pricing" class="pricing section bg-white">
    
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Kursus yang Populer</h2>
        <p>Kursus-kursus ini populer dan direkomendasikan oleh banyak peserta.</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4 justify-content-center">

            {{-- Kartu untuk Kursus Terpopuler ke-2 (di sisi kiri) --}}
            @if($secondMostPopularCourse)
                @php $course = $secondMostPopularCourse; @endphp
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="pricing-card">
                        <h3>{{ $course->title }}</h3>
                        <div class="price">
                            @if($course->payment_type === 'money')
                                @if($course->price > 0)
                                    <span class="currency">Rp.</span>
                                    <span class="amount">{{ number_format($course->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="amount">Mulai Belajar</span>
                                @endif
                            @elseif($course->payment_type === 'diamonds')
                                <span class="amount" style="font-size: 1.5rem;"><i class="fa fa-diamond mr-2"></i> {{ number_format($course->diamond_price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <p class="description">{{ Str::limit($course->description, 100) }}</p>
                        <h4>Dilengkapi:</h4>
                        <ul class="features-list">
                            <li><i class="bi bi-person-workspace"></i> {{ $course->lessons_count }} Materi</li>
                            <li><i class="bi bi-people"></i> {{ $course->students_count }}+ Siswa</li>
                            <li><i class="bi bi-award"></i> Sertifikat</li>
                        </ul>
                        <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-primary">
                            Detail Kursus <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endif

            {{-- Kartu untuk Kursus PALING Populer (di tengah) --}}
            @if($mostPopularCourse)
                @php $course = $mostPopularCourse; @endphp
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="pricing-card popular">
                        <div class="popular-badge">Paling Populer</div>
                        <h3>{{ $course->title }}</h3>
                        <div class="price">
                            @if($course->payment_type === 'money')
                                @if($course->price > 0)
                                    <span class="currency">Rp.</span>
                                    <span class="amount">{{ number_format($course->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="amount">Mulai Belajar</span>
                                @endif
                            @elseif($course->payment_type === 'diamonds')
                                <span class="amount" style="font-size: 1.5rem;"><i class="fa fa-diamond mr-2"></i> {{ number_format($course->diamond_price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <p class="description">{{ Str::limit($course->description, 100) }}</p>
                        <h4>Dilengkapi:</h4>
                        <ul class="features-list">
                            <li><i class="bi bi-person-workspace"></i> {{ $course->lessons_count }} Materi</li>
                            <li><i class="bi bi-people"></i> {{ $course->students_count }}+ Siswa</li>
                            <li><i class="bi bi-award"></i> Sertifikat</li>
                        </ul>
                        <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-light">
                            Detail Kursus <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endif

            {{-- Kartu untuk Kursus Terpopuler ke-3 (di sisi kanan) --}}
            @if($thirdMostPopularCourse)
                @php $course = $thirdMostPopularCourse; @endphp
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="pricing-card">
                        <h3>{{ $course->title }}</h3>
                        <div class="price">
                            @if($course->payment_type === 'money')
                                @if($course->price > 0)
                                    <span class="currency">Rp.</span>
                                    <span class="amount">{{ number_format($course->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="amount">Gratis</span>
                                @endif
                            @elseif($course->payment_type === 'diamonds')
                                <span class="amount" style="font-size: 1.5rem;"><i class="fa fa-diamond mr-2"></i> {{ number_format($course->diamond_price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <p class="description">{{ Str::limit($course->description, 100) }}</p>
                        <h4>Dilengkapi:</h4>
                        <ul class="features-list">
                            <li><i class="bi bi-person-workspace"></i> {{ $course->lessons_count }} Materi</li>
                            <li><i class="bi bi-people"></i> {{ $course->students_count }}+ Siswa</li>
                            <li><i class="bi bi-award"></i> Sertifikat</li>
                        </ul>
                        <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-primary">
                            Detail Kursus <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</section><!-- /Pricing Section -->

      <!-- Call To Action Section - Lihat Kursus Lainnya -->
    <section id="call-to-action-2" class="call-to-action-2 section dark-background text-white py-5">

    <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
        <div class="col-xl-10">
            <div class="text-center">
            <h3>Cari Kursus Lainnya?</h3>
            <p>Jelajahi berbagai pilihan kursus menarik lainnya yang sesuai dengan minat dan kebutuhan belajarmu. Tingkatkan skill dan kariermu sekarang!</p>
            <a class="cta-btn btn btn-outline-light mt-3 px-4 py-2" href="{{ route('courses') }}">Lihat Semua Kursus</a>
            </div>
        </div>
        </div>
    </div>

    </section><!-- /Call To Action Section -->


<!-- Testimonials Section -->
<section id="testimonials" class="testimonials section light-background">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Testimoni Peserta</h2>
        <p>Berbagai pengalaman nyata dari peserta yang telah menggunakan platform kami.</p>
    </div><!-- End Section Title -->

    <div class="container">
        <div class="row g-5">
            @if(isset($platformReviews) && $platformReviews->isNotEmpty())
                @foreach($platformReviews as $review)
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                    <div class="testimonial-item">
                        <a href="{{ route('profile.show', $review->user->id) }}">
                          <img src="{{ asset($review->user->profile_picture_url ?? 'assets/profile-images/avatar-1.png') }}" class="testimonial-img" alt="">
                          <h3>{{ $review->user->name }}</h3>
                        </a>

                        <h4>{{ $review->user->studentProfile->headline ?? 'Siswa' }}</h4>
                        <div class="stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </div>
                        <p>
                            <i class="bi bi-quote quote-icon-left"></i>
                            <span>{{ $review->comment }}</span>
                            <i class="bi bi-quote quote-icon-right"></i>
                        </p>
                    </div>
                </div><!-- End testimonial item -->
                @endforeach
            @else
                <div class="col-12 text-center">
                    <p class="text-muted">Jadilah yang pertama memberikan testimoni untuk platform ini!</p>
                </div>
            @endif
        </div>
    </div>
</section><!-- /Testimonials Section -->

<!-- Call-to-Action Section -->
<section id="call-to-action-2" class="call-to-action-2 section dark-background text-white py-5">
    <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
            <div class="col-xl-10">
                <div class="text-center">
                    <h3>Periksa Semua Testimoni</h3>
                    <p>Kami menerima banyak feedback positif dari pelanggan kami. Yuk, lihat pengalaman mereka menggunakan layanan kami!</p>
                    <a class="cta-btn btn btn-outline-light mt-3 px-4 py-2" href="{{ route('testimonials') }}">Lihat Semua Testimoni</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
