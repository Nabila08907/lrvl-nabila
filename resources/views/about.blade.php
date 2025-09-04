@extends('layouts.app')

@section('content')
<!-- About Section -->
<section class="content-section">
    <div class="container">
        <h1 class="section-title center">About </h1>
        
        <div class="about-text">
            <p>PsychoCenter hadir dengan komitmen untuk memberikan layanan kesehatan mental yang profesional, empatik, dan terjangkau bagi semua orang. Kami percaya bahwa setiap individu berhak mendapatkan dukungan untuk mencapai kesejahteraan jiwa yang optimal.
Didukung oleh tim psikolog, psikiater, dan konselor yang berpengalaman dan berlisensi, kami menyediakan layanan konseling individu, terapi keluarga, workshop, dan pendampingan untuk berbagai isu psikologis seperti kecemasan, depresi, trauma, dan masalah penyesuaian diri.
</p>
        </div>
        
        <div class="about-text">
            <p>Pendekatan kami bersifat holistik dan personalize, karena kami memahami bahwa perjalanan setiap orang adalah unik. Di PsychoCenter, cerita Anda didengarkan, perasaan Anda divalidasi, dan pemulihan Anda adalah prioritas kami.

<br>Visi Kami: Menjadi pusat layanan kesehatan mental terdepan yang mendukung terciptanya masyarakat yang lebih sehat dan sadar akan pentingnya kesehatan jiwa.</em></p>
        </div>
        
        <hr class="my-5">
        
        <div class="row mt-5">
            <div class="col-md-6">
                <h3>Psycho Center</h3>
                <ul class="list-unstyled">
                    <li class="mb-2">
                    <a class="nav-link {{ Request::is('about') ? 'active' : '' }}" href="{{ url('/about') }}"> <strong> About </strong> </a>
                    </li>
                    <li class="mb-2">
                    <a class="nav-link {{ Request::is('login') ? 'active' : '' }}" href="{{ url('/login') }}"> <strong> Login </strong> </a>
                   </li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection