<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sertifikat - {{ $course->title }}</title>

<style>

@page{
margin:0;
size:A4 landscape;
}

body{
margin:0;
padding:0;
font-family:"Times New Roman", Times, serif;
}

.certificate-container{
position:relative;
width:297mm;
height:210mm;
}

/* background */
.background-image{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
z-index:-1;
}

/* LOGO */
.platform-logo{
position:absolute;
top:10mm;
left:50%;
transform:translateX(-50%);
}

/* JUDUL SERTIFIKAT */
.certificate-title{
position:absolute;
top:40mm;
left:50%;
transform:translateX(-50%);
font-size:30px;
font-weight:bold;
letter-spacing:2px;
}

/* NOMOR */
.certificate-code{
position:absolute;
top:50mm;
left:50%;
transform:translateX(-50%);
font-size:16px;
}

/* teks pembuka */
.certificate-intro{
position:absolute;
top:60mm;
left:50%;
transform:translateX(-50%);
font-size:20px;
}

/* NAMA PESERTA */
.student-name{
position:absolute;
top:70mm;
left:50%;
transform:translateX(-50%);
font-size:44px;
font-weight:bold;
letter-spacing:1px;
}

/* DESKRIPSI */
.certificate-description{
position:absolute;
top:90mm;
left:50%;
transform:translateX(-50%);
width:80%;
text-align:center;
font-size:18px;
line-height:1.6;
}

/* tanggal */
.issue-date{
position:absolute;
top:125mm;
left:50%;
transform:translateX(-50%);
font-size:18px;
text-align:center;
}

.signature-name{
position:absolute;
top:175mm;
left:50%;
transform:translateX(-50%);
font-size:18px;
font-weight:bold;
text-align:center;
}
.position-title{
position:absolute;
top:135mm;
left:50%;
transform:translateX(-50%);
font-size:18px;
text-align:center;
width:70%;
}

/* tanda tangan */
.signature-image{
position:absolute;
top:145mm;
left:50%;
transform:translateX(-50%);
width:200px;
height:auto;
}
</style>
</head>

<body>

@php
$settings = \App\Models\SiteSetting::first();
@endphp

<div class="certificate-container">

<img src="{{ public_path('assets/images/certificate-background.png') }}" class="background-image">

<!-- LOGO -->
<div class="platform-logo">

@if(isset($settings) && $settings->logo_path)

<img src="{{ public_path('storage/'.$settings->logo_path) }}" style="height:110px;">

@else

<strong>{{ $settings->site_name ?? 'LMS Platform' }}</strong>

@endif

</div>

<!-- JUDUL -->
<div class="certificate-title">
SERTIFIKAT
</div>

<!-- INTRO -->
<div class="certificate-intro">
Sertifikat ini menerangkan bahwa:
</div>

<!-- NOMOR -->
<div class="certificate-code">
Nomor : {{ $certificate->certificate_code }}
</div>

<!-- NAMA PESERTA -->
<div class="student-name">
{{ strtoupper($user->name) }}
</div>

<!-- DESKRIPSI -->
<div class="certificate-description">

Telah menyelesaikan modul 
<strong>{{ $course->title }}</strong> -
melalui pembelajaran daring (online) yang diselenggarakan oleh
<strong>Balai Besar Pengawas Obat dan Makanan di Kendari</strong> dan
melalui website LANTERA BBPOM (Layanan Akses Navigasi Terpadu Edukasi, Riset, dan Absensi)
<strong>https://kendari.pom.go.id</strong>.

</div>

<!-- TANGGAL -->
<div class="issue-date">
Kendari, {{ $certificate->issued_at->format('d F Y') }}
</div>

<!-- JABATAN -->
<div class="position-title">
Kepala Balai Besar Pengawas Obat dan Makanan di Kendari
</div>

<!-- TANDA TANGAN -->
<img src="{{ public_path('assets/images/ttd.jpg') }}" class="signature-image">

<!-- NAMA PENANDATANGAN -->
<div class="signature-name">
...........................
</div>
</div>

</body>
</html>