@extends('layouts.main')
@section('home-wrapper')
<div class="home-wrapper">
    <!-- Hero Section -->
    <section class="hero-banner">
        <div class="hero-text-area">
            <h1 class="hero-main-title">
                Membangun <span class="highlight-text">Generasi Unggul</span> Berkarakter & Berprestasi
            </h1>
            <p class="hero-description">
                SMA Negeri 1 berkomitmen untuk memberikan pendidikan berkualitas dengan mengintegrasikan akademik, karakter, dan pengembangan bakat siswa menuju kesuksesan masa depan.
            </p>
            <div class="hero-action-buttons">
                <a href="/visimisi" class="primary-button">Pelajari Lebih Lanjut</a>
                <a href="/contact" class="secondary-button">Hubungi Kami</a>
            </div>
        </div>
        <div class="hero-visual-area">
            <div class="visual-placeholder">
                <svg class="illustration-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="statistics-container">
        <div class="stat-card-item">
            <div class="stat-number-display">1200+</div>
            <div class="stat-label-text">Siswa Aktif</div>
        </div>
        <div class="stat-card-item">
            <div class="stat-number-display">85+</div>
            <div class="stat-label-text">Guru Profesional</div>
        </div>
        <div class="stat-card-item">
            <div class="stat-number-display">45+</div>
            <div class="stat-label-text">Prestasi Tahun Ini</div>
        </div>
        <div class="stat-card-item">
            <div class="stat-number-display">98%</div>
            <div class="stat-label-text">Kelulusan</div>
        </div>
    </section>

    <!-- Features Section -->
    <div class="features-section-title">
        <h2>Keunggulan Kami</h2>
        <p>Fasilitas dan program unggulan untuk mendukung prestasi siswa</p>
    </div>

    <section class="features-grid-layout">
        <div class="feature-card-box">
            <div class="feature-icon-wrapper">
                <svg class="feature-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h3 class="feature-card-title">Kurikulum Modern</h3>
            <p class="feature-card-description">Menerapkan kurikulum terkini yang disesuaikan dengan kebutuhan zaman dan perkembangan teknologi.</p>
        </div>

        <div class="feature-card-box">
            <div class="feature-icon-wrapper">
                <svg class="feature-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="feature-card-title">Fasilitas Lengkap</h3>
            <p class="feature-card-description">Laboratorium modern, perpustakaan digital, dan ruang kelas ber-AC untuk kenyamanan belajar.</p>
        </div>

        <div class="feature-card-box">
            <div class="feature-icon-wrapper">
                <svg class="feature-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h3 class="feature-card-title">Guru Berkualitas</h3>
            <p class="feature-card-description">Tenaga pengajar profesional dan berpengalaman dengan dedikasi tinggi dalam mendidik.</p>
        </div>

        <div class="feature-card-box">
            <div class="feature-icon-wrapper">
                <svg class="feature-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
            </div>
            <h3 class="feature-card-title">Prestasi Gemilang</h3>
            <p class="feature-card-description">Raih berbagai prestasi akademik dan non-akademik tingkat nasional maupun internasional.</p>
        </div>

        <div class="feature-card-box">
            <div class="feature-icon-wrapper">
                <svg class="feature-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="feature-card-title">Ekstrakurikuler</h3>
            <p class="feature-card-description">Beragam pilihan ekstrakurikuler untuk mengembangkan bakat dan minat siswa.</p>
        </div>

        <div class="feature-card-box">
            <div class="feature-icon-wrapper">
                <svg class="feature-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="feature-card-title">Jaringan Alumni</h3>
            <p class="feature-card-description">Komunitas alumni yang kuat dan mendukung perkembangan karir siswa.</p>
        </div>
    </section>

    <!-- News & Announcement Section -->
    <section class="news-announcement-area">
        <h2 class="news-header-title">Berita & Pengumuman Terbaru</h2>
        <div class="news-items-list">
            <div class="news-single-item">
                <div class="news-date-badge">
                    <span class="news-day-number">25</span>
                    <span class="news-month-text">Sep</span>
                </div>
                <div class="news-content-text">
                    <h3 class="news-item-title">Siswa SMA Negeri 1 Raih Juara Olimpiade Sains Nasional</h3>
                    <p class="news-item-excerpt">Tim olimpiade sains berhasil meraih medali emas dan perak pada kompetisi tingkat nasional yang diselenggarakan di Jakarta.</p>
                </div>
            </div>

            <div class="news-single-item">
                <div class="news-date-badge">
                    <span class="news-day-number">20</span>
                    <span class="news-month-text">Sep</span>
                </div>
                <div class="news-content-text">
                    <h3 class="news-item-title">Pendaftaran Siswa Baru Tahun Ajaran 2025/2026</h3>
                    <p class="news-item-excerpt">Informasi lengkap mengenai pendaftaran siswa baru akan dibuka mulai bulan November 2024. Pantau terus website kami.</p>
                </div>
            </div>

            <div class="news-single-item">
                <div class="news-date-badge">
                    <span class="news-day-number">15</span>
                    <span class="news-month-text">Sep</span>
                </div>
                <div class="news-content-text">
                    <h3 class="news-item-title">Peringatan HUT Kemerdekaan RI ke-79</h3>
                    <p class="news-item-excerpt">Seluruh warga sekolah merayakan HUT Kemerdekaan dengan berbagai lomba dan kegiatan yang meriah dan penuh semangat.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection