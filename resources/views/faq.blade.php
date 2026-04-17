@extends('layouts.home-layout')

@section('title', 'Wahana Edukasi')

@section('content')

<!-- Custom CSS untuk Premium FAQ Section -->
<style>
/* FAQ Premium Styles */
.faq-premium {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    padding: 140px 0;
    position: relative;
    overflow: hidden;
}

.faq-premium::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: var(--gradient-main);
    opacity: 0.2;
}

.faq-hero {
    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(30px);
    border-radius: 32px;
    padding: 60px 48px;
    border: 1px solid rgba(255,255,255,0.4);
    box-shadow: 0 30px 60px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
    margin-bottom: 60px;
}

.faq-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: var(--gradient-main);
}

.faq-hero-icon {
    position: absolute;
    top: -50px;
    right: -50px;
    width: 120px;
    height: 120px;
    background: var(--gradient-main);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2.5rem;
    box-shadow: 0 20px 40px rgba(79,70,229,0.4);
    animation: float 6s ease-in-out infinite;
}

.faq-title {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 900;
    background: var(--gradient-main);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 24px;
    line-height: 1.2;
}

.faq-description {
    font-size: 1.25rem;
    color: #64748b;
    font-weight: 400;
    line-height: 1.7;
}

/* Premium Accordion */
.accordion-premium {
    --bs-accordion-bg: rgba(255,255,255,0.8);
    --bs-accordion-border-color: rgba(255,255,255,0.3);
    --bs-accordion-btn-bg: transparent;
    --bs-accordion-btn-color: #334155;
    --bs-accordion-active-bg: rgba(79,70,229,0.1);
    --bs-accordion-active-color: var(--primary);
}

.accordion-item-premium {
    border: 1px solid rgba(255,255,255,0.2) !important;
    border-radius: 24px !important;
    margin-bottom: 20px;
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(20px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: all 0.3s ease;
}

.accordion-item-premium:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    border-color: rgba(79,70,229,0.3);
}

.accordion-button-premium {
    padding: 28px 36px !important;
    font-size: 1.125rem;
    font-weight: 700;
    color: #1e293b !important;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    position: relative;
    overflow: hidden;
}

.accordion-button-premium::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 6px;
    background: var(--gradient-main);
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.accordion-button-premium:not(.collapsed)::before {
    transform: scaleY(1);
}

.accordion-button-premium:not(.collapsed) {
    background: rgba(79,70,229,0.08) !important;
    color: var(--primary) !important;
    box-shadow: none !important;
}

.accordion-button-premium:focus {
    box-shadow: none !important;
    border-color: rgba(79,70,229,0.2) !important;
}

.accordion-body-premium {
    padding: 0 36px 36px !important;
    color: #475569;
    line-height: 1.8;
    font-size: 1.05rem;
}

.accordion-button-premium::after {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%234F46E5'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
    transform: rotate(-90deg);
    transition: transform 0.3s ease;
}

.accordion-button-premium:not(.collapsed)::after {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%234F46E5'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
    transform: rotate(0deg);
}

/* Floating Elements */
.floating-faq {
    position: absolute;
    opacity: 0.05;
    animation: float 10s ease-in-out infinite;
}

.floating-faq-1 {
    top: 20%;
    left: 5%;
    font-size: 8rem;
    z-index: 0;
}

.floating-faq-2 {
    bottom: 20%;
    right: 10%;
    font-size: 6rem;
    animation-delay: -3s;
}

/* CTA Premium */
.cta-faq-premium {
    background: var(--gradient-main);
    border-radius: 32px;
    padding: 80px 60px;
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
    margin: 60px 0;
}

.cta-faq-premium::before {
    content: '';
    position: absolute;
    top: -30%;
    right: -20%;
    width: 400px;
    height: 400px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    animation: float 12s ease-in-out infinite;
}

.cta-faq-title {
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 900;
    margin-bottom: 20px;
}

.cta-faq-btn {
    background: rgba(255,255,255,0.95);
    color: var(--primary);
    border: none;
    padding: 20px 60px;
    font-weight: 800;
    font-size: 1.25rem;
    border-radius: 50px;
    transition: all 0.4s ease;
    backdrop-filter: blur(20px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

.cta-faq-btn:hover {
    background: white;
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 30px 60px rgba(0,0,0,0.3);
    color: var(--primary);
}

/* Responsive */
@media (max-width: 992px) {
    .faq-hero { padding: 40px 32px; margin-bottom: 40px; }
    .faq-hero-icon { display: none; }
    .accordion-button-premium { padding: 24px 28px !important; }
    .accordion-body-premium { padding: 0 28px 28px !important; }
}

@media (max-width: 768px) {
    .faq-premium { padding: 80px 0; }
    .cta-faq-premium { padding: 60px 40px; margin: 40px 0; }
}
</style>

<!-- PREMIUM FAQ SECTION -->
<section class="faq-premium" id="faq">
    <!-- Floating Decorations -->
    <div class="floating-faq floating-faq-1">
        <i class="bi bi-question-circle-fill"></i>
    </div>
    <div class="floating-faq floating-faq-2">
        <i class="bi bi-lightbulb-fill"></i>
    </div>

    <div class="container">
        <div class="row align-items-center gy-5">
            <!-- FAQ Hero Section -->
            <div class="col-lg-5">
                <div class="faq-hero position-relative" data-aos="fade-up">
                    <div class="faq-hero-icon">
                        <i class="bi bi-question-diamond-fill"></i>
                    </div>
                    <h2 class="faq-title mb-4">
                        Pertanyaan Umum
                    </h2>
                    <p class="faq-description">
                        Temukan jawaban cepat untuk pertanyaan yang paling sering ditanyakan. 
                        Hemat waktu dan langsung mulai belajarmu!
                    </p>
                    <div class="mt-5 pt-4 border-top">
                        <div class="d-flex align-items-center text-primary fw-bold">
                            <div class="bg-primary-subtle rounded-circle me-3 p-2">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>
                            <span>Balas dalam 24 jam</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Premium Accordion -->
            <div class="col-lg-7" data-aos="fade-left" data-aos-delay="200">
                <div class="accordion accordion-premium" id="faqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item accordion-item-premium">
                        <h3 class="accordion-header" id="faq1">
                            <button class="accordion-button accordion-button-premium collapsed" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse1">
                                Bagaimana cara mendaftar di platform ini?
                            </button>
                        </h3>
                        <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body accordion-body-premium">
                                Cukup klik tombol <strong>"Daftar Gratis"</strong> di pojok kanan atas, isi data diri yang diminta, lalu konfirmasi email kamu. Dalam 2 menit, kamu sudah bisa mulai belajar!
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item accordion-item-premium">
                        <h3 class="accordion-header" id="faq2">
                            <button class="accordion-button accordion-button-premium collapsed" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse2">
                                Apa itu Platform Pembelajaran Digital?
                            </button>
                        </h3>
                        <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body accordion-body-premium">
                                Platform modern berbasis cloud yang memfasilitasi pembelajaran interaktif dengan video HD, quiz otomatis, forum diskusi, dan sertifikat digital. Dirancang untuk semua level - pemula hingga expert.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item accordion-item-premium">
                        <h3 class="accordion-header" id="faq3">
                            <button class="accordion-button accordion-button-premium collapsed" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse3">
                                Bagaimana cara menghubungi support?
                            </button>
                        </h3>
                        <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body accordion-body-premium">
                                Chat live 24/7 melalui menu <strong>"Bantuan"</strong>, email ke <strong>support@wahanaedu.com</strong>, atau WhatsApp Business. Tim support merespon dalam <strong>kurang dari 1 jam</strong>.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="accordion-item accordion-item-premium">
                        <h3 class="accordion-header" id="faq4">
                            <button class="accordion-button accordion-button-premium collapsed" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse4">
                                Lupa password? Ada fitur reset?
                            </button>
                        </h3>
                        <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body accordion-body-premium">
                                Ya! Klik <strong>"Lupa Password"</strong> di halaman login → masukkan email → dapatkan link reset instan. Aman dengan enkripsi 2FA dan berlaku 15 menit.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="accordion-item accordion-item-premium">
                        <h3 class="accordion-header" id="faq5">
                            <button class="accordion-button accordion-button-premium collapsed" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse5">
                                Tidak terima email aktivasi?
                            </button>
                        </h3>
                        <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body accordion-body-premium">
                                Cek folder <strong>Spam/Junk</strong> atau gunakan tombol <strong>"Kirim Ulang"</strong>. Disarankan pakai Gmail. Alternatif: login via Google/Apple langsung tanpa verifikasi email.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="accordion-item accordion-item-premium">
                        <h3 class="accordion-header" id="faq6">
                            <button class="accordion-button accordion-button-premium collapsed" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse6">
                                Apakah progress belajar tersimpan otomatis?
                            </button>
                        </h3>
                        <div id="collapse6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body accordion-body-premium">
                                <strong>100% otomatis!</strong> Progress, bookmark, dan catatan tersimpan real-time di cloud. Bisa lanjut dari device mana saja tanpa kehilangan progress.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 🔥 PREMIUM CTA SECTION -->
<section class="cta-faq-premium position-relative overflow-hidden" data-aos="zoom-in" data-aos-delay="100">
    <!-- Background Blob Decorations -->
    <div class="blob blob-cta-1 position-absolute" style="top: -20%; left: -10%; width: 300px; height: 300px; background: linear-gradient(45deg, rgba(79,70,229,0.1), rgba(6,182,212,0.1));"></div>
    <div class="blob blob-cta-2 position-absolute" style="bottom: -15%; right: -5%; width: 250px; height: 250px; background: linear-gradient(45deg, rgba(124,58,237,0.1), rgba(245,158,11,0.1)); animation-delay: -2s;"></div>

    <div class="container position-relative z-3 py-5 py-lg-0">
        <div class="row justify-content-center text-center">
            <div class="col-xl-8 col-lg-10">
                <!-- Main Title -->
                <h2 class="cta-faq-title display-4 fw-bold mb-4 lh-1-2" 
                    style="background: linear-gradient(135deg, #ffffff 0%, rgba(255,255,255,0.9) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    Masih Ada Pertanyaan?
                </h2>
                
                <!-- Subtitle -->
                <p class="lead mb-5 px-3 px-md-0 opacity-95" style="font-size: 1.3rem; line-height: 1.6; color: rgba(255,255,255,0.95);">
                    Tim support profesional siap membantu <strong>24/7</strong>. 
                    Mulai perjalanan belajarmu sekarang juga dengan platform terbaik!
                </p>
                
                <!-- CTA Buttons -->
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center align-items-center">
                    <a href="{{ route('contact') }}" class="btn cta-faq-btn btn-lg px-5 py-3">
                        <i class="bi bi-chat-dots-fill me-2"></i>
                        Chat Support
                    </a>
                    <a href="{{ route('faqs') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                        <i class="bi bi-question-circle-fill me-2"></i>
                        Lihat FAQ Lengkap
                    </a>
                </div>
                
                <!-- Trust Badge -->
                <div class="mt-5 pt-4 d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4 text-white-50 small">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-white bg-opacity-20 rounded-circle p-2">
                            <i class="bi bi-shield-check fs-5"></i>
                        </div>
                        <span>Respon <strong>kurang dari 1 jam</strong></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-white bg-opacity-20 rounded-circle p-2">
                            <i class="bi bi-headset fs-5"></i>
                        </div>
                        <span><strong>Live Chat 24/7</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Additional CSS untuk CTA Section (tambahkan di <style> atau file CSS) -->
<style>
/* CTA Premium Styles */
.cta-faq-premium {
    background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 50%, #06B6D4 100%);
    min-height: 400px;
    display: flex;
    align-items: center;
    margin: 80px 0;
    border-radius: 32px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 40px 120px rgba(79,70,229,0.3);
}

.cta-faq-premium::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 30% 20%, rgba(255,255,255,0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
    pointer-events: none;
    z-index: 1;
}

.cta-faq-btn {
    background: rgba(255,255,255,0.95);
    color: var(--primary, #4F46E5) !important;
    border: none !important;
    padding: 18px 40px !important;
    font-weight: 800 !important;
    font-size: 1.125rem !important;
    border-radius: 50px !important;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
    backdrop-filter: blur(20px) !important;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    position: relative;
    overflow: hidden;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    min-width: 200px;
    justify-content: center;
}

.cta-faq-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.6s ease;
    z-index: 1;
}

.cta-faq-btn:hover::before {
    left: 100%;
}

.cta-faq-btn:hover {
    transform: translateY(-6px) scale(1.05) !important;
    box-shadow: 0 30px 60px rgba(0,0,0,0.25) !important;
    color: var(--primary, #4F46E5) !important;
    background: white !important;
}

.blob-cta-1, .blob-cta-2 {
    border-radius: 50%;
    filter: blur(80px);
    animation: float 8s ease-in-out infinite;
    z-index: 0;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-15px) rotate(120deg); }
    66% { transform: translateY(-5px) rotate(240deg); }
}

/* Responsive */
@media (max-width: 768px) {
    .cta-faq-premium {
        margin: 60px 20px;
        border-radius: 24px;
        min-height: 350px;
    }
    
    .cta-faq-btn {
        min-width: 180px;
        padding: 16px 32px !important;
        font-size: 1rem !important;
    }
    
    .cta-faq-title {
        font-size: 2rem !important;
    }
}
</style>

<!-- JavaScript untuk Counter Animation (jika diperlukan) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // AOS initialization (pastikan AOS sudah di-load)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    }
});
</script>

@endsection