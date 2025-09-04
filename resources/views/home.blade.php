@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">Hi, This Is Psycho Center</h1>
        <p class="hero-subtitle">Ruang aman Anda untuk tumbuh dan pulih telah menanti.</p>
    </div>
</section>

<!-- Intro Section -->
<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title"> Psycho Center</h2>
                <p class="about-text"> PsychoCenter bukan sekadar klinik <br> ini adalah komunitas yang peduli dan siap mendukungmu hingga kamu merasa pulih dan berdaya. Kepercayaan dan kenyamananmu adalah prioritas kami. Setiap cerita ditangani dengan kerahasiaan penuh dan kehangatan.</p>
                <div class="mt-5">
                    <a href="{{ route('about') }}" class="btn btn-outline-primary me-3">About</a>
                    <a href="{{ route('contacts') }}" class="btn btn-primary">Contacts</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/pyscho_center.jpg') }}" alt="Nabila smiling warmly, seated at a desk with design sketches and a laptop, in a bright modern workspace, conveying a friendly and creative atmosphere" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>
@endsection