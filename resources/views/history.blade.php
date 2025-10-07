@extends('layouts.main')
@section('history-main-container')
<div class="history-main-container">
    <!-- Header -->
    <header class="history-page-header">
        <h1 class="history-main-heading">Sejarah Kami</h1>
        <p class="history-intro-text">
            Perjalanan panjang SMA Negeri 1 dalam membangun pendidikan berkualitas dan mencetak generasi-generasi terbaik bangsa sejak didirikan hingga saat ini.
        </p>
    </header>

    <!-- Timeline -->
    <div class="timeline-wrapper">
        <div class="timeline-center-line"></div>

        <div class="timeline-event-item">
            <div class="timeline-year-badge">1985</div>
            <div class="timeline-content-box">
                <div class="timeline-icon-circle">
                    <svg class="timeline-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="timeline-event-title">Pendirian Sekolah</h3>
                <p class="timeline-event-description">
                    SMA Negeri 1 resmi didirikan dengan 3 kelas dan 120 siswa. Dimulai dengan fasilitas sederhana namun semangat yang tinggi untuk memberikan pendidikan terbaik.
                </p>
            </div>
        </div>

        <div class="timeline-event-item">
            <div class="timeline-year-badge">1990</div>
            <div class="timeline-content-box">
                <div class="timeline-icon-circle">
                    <svg class="timeline-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="timeline-event-title">Ekspansi Fasilitas</h3>
                <p class="timeline-event-description">
                    Pembangunan gedung baru dengan tambahan laboratorium IPA, perpustakaan, dan ruang kelas modern untuk menampung 500 siswa.
                </p>
            </div>
        </div>

        <div class="timeline-event-item">
            <div class="timeline-year-badge">2000</div>
            <div class="timeline-content-box">
                <div class="timeline-icon-circle">
                    <svg class="timeline-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <h3 class="timeline-event-title">Akreditasi A Pertama</h3>
                <p class="timeline-event-description">
                    Pencapaian bersejarah dengan meraih akreditasi A untuk pertama kalinya, menandai komitmen terhadap standar pendidikan berkualitas.
                </p>
            </div>
        </div>

        <div class="timeline-event-item">
            <div class="timeline-year-badge">2010</div>
            <div class="timeline-content-box">
                <div class="timeline-icon-circle">
                    <svg class="timeline-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="timeline-event-title">Era Digital</h3>
                <p class="timeline-event-description">
                    Transformasi digital dengan implementasi sistem pembelajaran berbasis teknologi, laboratorium komputer, dan smart classroom.
                </p>
            </div>
        </div>

        <div class="timeline-event-item">
            <div class="timeline-year-badge">2020</div>
            <div class="timeline-content-box">
                <div class="timeline-icon-circle">
                    <svg class="timeline-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="timeline-event-title">Sekolah Adiwiyata Nasional</h3>
                <p class="timeline-event-description">
                    Meraih penghargaan Sekolah Adiwiyata Nasional atas komitmen dalam pendidikan lingkungan hidup dan program Go Green.
                </p>
            </div>
        </div>

        <div class="timeline-event-item">
            <div class="timeline-year-badge">2024</div>
            <div class="timeline-content-box">
                <div class="timeline-icon-circle">
                    <svg class="timeline-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="timeline-event-title">Masa Kini</h3>
                <p class="timeline-event-description">
                    Terus berinovasi dengan 1200+ siswa, fasilitas modern lengkap, dan prestasi gemilang di berbagai bidang akademik maupun non-akademik.
                </p>
            </div>
        </div>
    </div>

    <!-- Achievement Highlights -->
    <section class="achievement-showcase">
        <h2 class="achievement-section-title">Pencapaian Selama 39 Tahun</h2>
        <div class="achievement-grid-layout">
            <div class="achievement-card-block">
                <div class="achievement-icon-holder">
                    <svg class="achievement-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div class="achievement-number-display">15,000+</div>
                <div class="achievement-label-text">Alumni Tersebar</div>
            </div>

            <div class="achievement-card-block">
                <div class="achievement-icon-holder">
                    <svg class="achievement-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="achievement-number-display">250+</div>
                <div class="achievement-label-text">Prestasi Diraih</div>
            </div>

            <div class="achievement-card-block">
                <div class="achievement-icon-holder">
                    <svg class="achievement-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="achievement-number-display">25+</div>
                <div class="achievement-label-text">Gedung & Fasilitas</div>
            </div>
        </div>
    </section>

    <!-- Milestone Highlights -->
    <section class="milestone-highlight-area">
        <h2 class="milestone-heading-text">Tonggak Bersejarah</h2>
        <div class="milestone-cards-container">
            <div class="milestone-info-card">
                <div class="milestone-card-year">1995</div>
                <h3 class="milestone-card-heading">Juara Umum Olimpiade Sains</h3>
                <p class="milestone-card-detail">
                    Meraih juara umum olimpiade sains tingkat provinsi untuk pertama kalinya, membuka jalan prestasi akademik yang gemilang.
                </p>
            </div>

            <div class="milestone-info-card">
                <div class="milestone-card-year">2005</div>
                <h3 class="milestone-card-heading">Program Kelas Internasional</h3>
                <p class="milestone-card-detail">
                    Meluncurkan program kelas internasional dengan kurikulum Cambridge, membuka peluang siswa untuk bersaing di level global.
                </p>
            </div>

            <div class="milestone-info-card">
                <div class="milestone-card-year">2015</div>
                <h3 class="milestone-card-heading">Sekolah Model Kurikulum 2013</h3>
                <p class="milestone-card-detail">
                    Ditunjuk sebagai sekolah percontohan implementasi Kurikulum 2013 di tingkat nasional oleh Kementerian Pendidikan.
                </p>
            </div>

            <div class="milestone-info-card">
                <div class="milestone-card-year">2023</div>
                <h3 class="milestone-card-heading">Sekolah Penggerak</h3>
                <p class="milestone-card-detail">
                    Terpilih sebagai Sekolah Penggerak dan menjadi rujukan dalam implementasi Kurikulum Merdeka di wilayah regional.
                </p>
            </div>
        </div>
    </section>

    <!-- Legacy Message -->
    <section class="legacy-message-section">
        <blockquote class="legacy-quote-text">
            "Dari masa ke masa, kami terus berkomitmen untuk mencetak generasi yang tidak hanya cerdas secara akademik, tetapi juga berkarakter kuat dan siap menghadapi tantangan zaman."
        </blockquote>
        <p class="legacy-author-name">- Visi SMA Negeri 1 -</p>
    </section>
</div>
@endsection