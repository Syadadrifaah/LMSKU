@extends('layouts.home-layout')

@section('title', 'Kursus Berhasil')

@section('content')
<section class="py-5" style="margin-top: 60px; background-color: #f8f9fa;">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                            <h2 class="fw-bold mt-3">Kursus Berhasil</h2>
                            <p class="text-muted">Terima kasih! Berikut detail kursus Anda.</p>
                        </div>

                        @if (session('success_message'))
                            <div class="alert alert-success">{{ session('success_message') }}</div>
                        @endif

                        <div class="bg-light rounded p-3 mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">No. Kursus:</span>
                                <span class="fw-bold">{{ $order->order_code }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Tanggal:</span>
                                <span>{{ $order->updated_at->format('d F Y, H:i') }} WITA</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('student.my_courses') }}" class="btn btn-primary w-100">
                                <i class="bi bi-book-fill me-2"></i> Lihat Kursus Saya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection