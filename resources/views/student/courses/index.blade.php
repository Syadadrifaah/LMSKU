@extends('layouts.app-layout')

@section('content')

<style>
    /* CARD */
.course-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
    transition: all .3s ease;
}

.course-card:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 50px rgba(0,0,0,0.12);
}

/* IMAGE */
.course-image-wrapper{
    position:relative;
    height:180px;
    overflow:hidden;
}

.course-image-wrapper img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.4s;
}

.course-card:hover img{
    transform:scale(1.08);
}

.image-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(to top, rgba(0,0,0,0.4), transparent);
}

/* CONTENT */
.course-content{
    padding:18px;
}

.course-title{
    font-weight:700;
    font-size:16px;
    color:#0f172a;
    margin-bottom:5px;
}

.course-instructor{
    font-size:13px;
    color:#64748b;
    text-decoration:none;
}

.course-instructor:hover{
    color:#2563eb;
}

/* PROGRESS */
.progress-wrapper{
    margin:15px 0;
}

.progress-label{
    display:flex;
    justify-content:space-between;
    font-size:12px;
    margin-bottom:5px;
    color:#64748b;
}

.progress-modern{
    height:8px;
    background:#e2e8f0;
    border-radius:20px;
    overflow:hidden;
}

.progress-bar-modern{
    height:100%;
    background:linear-gradient(90deg,#2563eb,#4f46e5);
    border-radius:20px;
    transition:width .5s ease;
}

/* BUTTON */
.btn-course{
    display:block;
    text-align:center;
    padding:10px;
    border-radius:12px;
    background:linear-gradient(90deg,#2563eb,#4f46e5);
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.btn-course:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(37,99,235,.3);
}

/* EMPTY STATE */
.empty-state{
    text-align:center;
    padding:60px 20px;
    background:white;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,0.05);
}

.empty-state i{
    font-size:50px;
    color:#94a3b8;
    margin-bottom:15px;
}

.btn-course-primary{
    display:inline-block;
    margin-top:15px;
    padding:12px 25px;
    border-radius:12px;
    background:linear-gradient(90deg,#2563eb,#4f46e5);
    color:white;
    text-decoration:none;
}
</style>
<div class="pcoded-content">
    <!-- Page-header start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Kursus Saya</h5>
                        <p class="m-b-0">Lanjutkan progres belajar Anda di kursus yang telah Anda miliki.</p>
                    </div>
                </div>
                <div class="col-md-12 d-flex mt-3">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}"><i class="fa fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="#!">Kursus Saya</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Page-header end -->

    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row">

    @forelse ($enrolledCourses as $course)

        @php
            $progress = 0;
            if ($course->lessons_count > 0) {
                $progress = ($course->completed_lessons_count / $course->lessons_count) * 100;
            }
        @endphp

        <div class="col-md-6 col-lg-4">

            <div class="course-card">

                {{-- IMAGE --}}
                <div class="course-image-wrapper">

                    <img src="{{ $course->thumbnail_url ? Storage::url($course->thumbnail_url) : 'https://placehold.co/600x400/e0edff/007bff?text=Kursus' }}"
                         alt="{{ $course->title }}">

                    <div class="image-overlay"></div>

                </div>

                {{-- CONTENT --}}
                <div class="course-content">

                    <h5 class="course-title">
                        {{ $course->title }}
                    </h5>

                    <a href="{{ route('profile.show', $course->instructor->id) }}"
                       class="course-instructor">
                        {{ $course->instructor->name }}
                    </a>

                    {{-- PROGRESS --}}
                    <div class="progress-wrapper">

                        <div class="progress-label">
                            <span>Progress</span>
                            <span>{{ round($progress) }}%</span>
                        </div>

                        <div class="progress-modern">
                            <div class="progress-bar-modern"
                                 style="width: {{ $progress }}%"></div>
                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <a href="{{ route('student.courses.show', $course->slug) }}"
                       class="btn-course">
                        Lanjutkan Belajar →
                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">
            <div class="empty-state">

                <i class="bi bi-journal-x"></i>

                <h4>Belum Ada Kursus</h4>

                <p>
                    Kamu belum terdaftar di kursus manapun.
                    Yuk mulai belajar sekarang!
                </p>

                <a href="{{ route('courses') }}" class="btn-course-primary">
                    Jelajahi Kursus
                </a>

            </div>
        </div>

    @endforelse

</div>

                    {{-- Navigasi Halaman --}}
                    <div class="row">
                        <div class="col-12 d-flex justify-content-center">
                            {{ $enrolledCourses->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection