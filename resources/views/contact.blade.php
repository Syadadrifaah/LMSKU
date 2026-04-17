@extends('layouts.home-layout')

@section('title', 'Wahana Edukasi')

@section('content')

<style>
:root{
    --primary:#4F46E5;
    --secondary:#7C3AED;
    --accent:#06B6D4;
    --highlight:#F59E0B;
}

body{
    background:#f8faff;
}

/* HERO CONTACT */
.contact-modern{
    padding:120px 0;
    position:relative;
    overflow:hidden;
    background:
    radial-gradient(circle at 20% 20%, rgba(79,70,229,.15), transparent 30%),
    radial-gradient(circle at 80% 30%, rgba(6,182,212,.15), transparent 30%),
    linear-gradient(135deg,#f8faff,#eef4ff);
}

.contact-modern::before{
    content:'';
    position:absolute;
    width:400px;
    height:400px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    border-radius:50%;
    filter:blur(140px);
    opacity:.18;
    top:-100px;
    left:-100px;
}

.contact-modern::after{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    background:var(--accent);
    border-radius:50%;
    filter:blur(120px);
    opacity:.15;
    bottom:-50px;
    right:-50px;
}

/* SECTION TITLE */
.section-title h2{
    font-size:42px;
    font-weight:800;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.section-title p{
    color:#64748b;
    font-size:17px;
}

/* INFO BOX */
.info-box{
    background:rgba(255,255,255,.7);
    backdrop-filter:blur(20px);
    padding:40px;
    border-radius:30px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
    border:1px solid rgba(255,255,255,.4);
    height:100%;
}

.info-box h3{
    font-weight:800;
    margin-bottom:15px;
}

.info-item{
    display:flex;
    gap:20px;
    margin-top:30px;
    padding:20px;
    border-radius:20px;
    transition:.4s;
}

.info-item:hover{
    background:white;
    transform:translateY(-5px);
    box-shadow:0 10px 30px rgba(79,70,229,.15);
}

.icon-box{
    width:65px;
    height:65px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:18px;
    font-size:24px;
    color:white;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    box-shadow:0 10px 25px rgba(79,70,229,.35);
}

/* FORM */
.contact-form{
    background:white;
    padding:45px;
    border-radius:30px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
}

.contact-form h3{
    font-weight:800;
    margin-bottom:15px;
}

.form-control{
    padding:18px 20px;
    border-radius:15px;
    border:none;
    background:#f1f5f9;
    transition:.3s;
}

.form-control:focus{
    background:white;
    box-shadow:0 0 0 4px rgba(79,70,229,.15);
    border:1px solid var(--primary);
}

/* BUTTON */
.btn-modern{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:white;
    padding:15px 40px;
    border:none;
    border-radius:50px;
    font-weight:700;
    transition:.4s;
    box-shadow:0 15px 30px rgba(79,70,229,.3);
}

.btn-modern:hover{
    transform:translateY(-3px);
    box-shadow:0 20px 40px rgba(79,70,229,.4);
    color:white;
}

/* CTA */
.cta-modern{
    padding:100px 0;
}

.cta-box{
    background:linear-gradient(135deg,var(--primary),var(--secondary),var(--accent));
    padding:70px;
    border-radius:35px;
    text-align:center;
    color:white;
    position:relative;
    overflow:hidden;
    box-shadow:0 25px 60px rgba(79,70,229,.3);
}

.cta-box::before{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,.15);
    border-radius:50%;
    top:-80px;
    right:-80px;
}

.cta-box h3{
    font-size:42px;
    font-weight:800;
}

.cta-btn{
    background:white;
    color:var(--primary);
    padding:15px 35px;
    border-radius:50px;
    font-weight:700;
    display:inline-block;
    margin-top:20px;
    transition:.3s;
}

.cta-btn:hover{
    transform:scale(1.05);
    background:#f8fafc;
    color:var(--secondary);
}

@media(max-width:768px){
    .section-title h2{
        font-size:30px;
    }

    .cta-box h3{
        font-size:28px;
    }

    .info-box,.contact-form{
        padding:25px;
    }
}
</style>


<!-- CONTACT SECTION -->
<section class="contact-modern">

    <div class="container">

        <div class="section-title text-center mb-5" data-aos="fade-up">
            <h2>Hubungi Kami</h2>
            <p>Punya pertanyaan atau butuh bantuan? Tim profesional kami siap membantu kapan saja.</p>
        </div>

        <div class="row g-4">

            <!-- LEFT INFO -->
            <div class="col-lg-5">
                <div class="info-box" data-aos="fade-right">

                    <h3>Informasi Kontak</h3>
                    <p>Kami siap membantu semua kebutuhan dan pertanyaan Anda terkait layanan platform.</p>

                    <div class="info-item">
                        <div class="icon-box">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div>
                            <h5>Lokasi Kami</h5>
                            <p>Kompleks Perkantoran, Bumi Praja, Anduonohu, Kec. Poasia<br>Kota Kendari, Sulawesi Tenggara 93231</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="icon-box">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div>
                            <h5>Nomor Telepon</h5>
                            <p>0851-7432-3714<br>(0401) 3195855 / 3195513</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="icon-box">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <h5>Email</h5>
                            <p>bpom_kendari@pom.go.id<br>kendari.pom.go.id</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT FORM -->
            <div class="col-lg-7">
                <div class="contact-form" data-aos="fade-left">

                    <h3>Kirim Pesan</h3>
                    <p>Isi form di bawah ini dan tim kami akan segera menghubungi Anda.</p>

                    <form action="forms/contact.php" method="post">

                        <div class="row g-4">

                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Nama Lengkap" required>
                            </div>

                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="Alamat Email" required>
                            </div>

                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Subjek Pesan" required>
                            </div>

                            <div class="col-12">
                                <textarea rows="6" class="form-control" placeholder="Tulis pesan Anda..." required></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn-modern">
                                    Kirim Pesan
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</section>


@guest
<section class="cta-modern">

    <div class="container">

        <div class="cta-box" data-aos="zoom-in">

            <h3>Ayo Mulai Sekarang!</h3>

            <p class="mt-3">
                Jangan tunggu nanti. Wujudkan tujuan dan impian Anda bersama platform pembelajaran terbaik kami.
            </p>

            <a href="{{ route('register') }}" class="cta-btn">
                Daftar Sekarang
            </a>

        </div>

    </div>

</section>
@endguest

@endsection