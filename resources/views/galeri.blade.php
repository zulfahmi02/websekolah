@extends('layouts.main')

@section('galeri-container-main')
<div class="galeri-container-main">
    <header class="galeri-header-area">
        <h1 class="galeri-main-title">Galeri Prestasi</h1>
        <p class="galeri-subtitle-description">
            Kumpulan prestasi gemilang yang telah diraih oleh siswa-siswi SMA Negeri 1 di berbagai bidang kompetisi tingkat lokal, nasional, hingga internasional.
        </p>
    </header>

    <div class="filter-tabs-wrapper">
        <button class="filter-tab-button active-tab" data-filter="all">Semua</button>
        <button class="filter-tab-button" data-filter="akademik">Akademik</button>
        <button class="filter-tab-button" data-filter="olahraga">Olahraga</button>
        <button class="filter-tab-button" data-filter="seni">Seni & Budaya</button>
        <button class="filter-tab-button" data-filter="teknologi">Teknologi</button>
        <button class="filter-tab-button" data-filter="lainnya">Lainnya</button>
    </div>

    <section class="highlight-prestasi-section">
        <div class="highlight-content-wrapper">
            <h2 class="highlight-main-heading">Prestasi Tahun 2024</h2>
            <div class="highlight-stats-row">
                <div class="highlight-stat-box">
                    <div class="highlight-stat-number">15</div>
                    <div class="highlight-stat-label">Medali Emas</div>
                </div>
                <div class="highlight-stat-box">
                    <div class="highlight-stat-number">22</div>
                    <div class="highlight-stat-label">Medali Perak</div>
                </div>
                <div class="highlight-stat-box">
                    <div class="highlight-stat-number">18</div>
                    <div class="highlight-stat-label">Medali Perunggu</div>
                </div>
                <div class="highlight-stat-box">
                    <div class="highlight-stat-number">8</div>
                    <div class="highlight-stat-label">Juara Umum</div>
                </div>
            </div>
        </div>
    </section>

    <section class="achievement-gallery-grid">
        <div class="achievement-card-wrapper" data-category="akademik">
            <div class="achievement-image-container">
                <div class="achievement-image-overlay">
                    <svg class="achievement-image-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="achievement-badge-category">Akademik</span>
            </div>
            <div class="achievement-content-area">
                <div class="achievement-date-text">
                    📅 25 September 2024
                </div>
                <h3 class="achievement-title-heading">Juara 1 Olimpiade Sains Nasional Bidang Matematika</h3>
                <p class="achievement-description-text">
                    Siswa kami berhasil meraih juara pertama dalam kompetisi Olimpiade Sains Nasional kategori Matematika tingkat SMA.
                </p>
                <div class="achievement-medal-display">
                    <div class="medal-icon-circle">
                        <svg class="medal-icon-svg" viewBox="0 0 24 24">
                            <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                        </svg>
                    </div>
                    <span class="medal-type-label">Medali Emas</span>
                </div>
            </div>
        </div>

        <!-- Tambahkan lebih banyak card prestasi untuk contoh pencarian -->
        <div class="achievement-card-wrapper" data-category="olahraga">
            <div class="achievement-image-container">
                <div class="achievement-image-overlay">
                    <svg class="achievement-image-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="achievement-badge-category">Olahraga</span>
            </div>
            <div class="achievement-content-area">
                <div class="achievement-date-text">
                    📅 10 Agustus 2024
                </div>
                <h3 class="achievement-title-heading">Juara 1 Turnamen Basket Provinsi</h3>
                <p class="achievement-description-text">
                    Tim basket SMA Negeri 1 meraih juara pertama dalam turnamen basket tingkat provinsi.
                </p>
                <div class="achievement-medal-display">
                    <div class="medal-icon-circle">
                        <svg class="medal-icon-svg" viewBox="0 0 24 24">
                            <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                        </svg>
                    </div>
                    <span class="medal-type-label">Medali Emas</span>
                </div>
            </div>
        </div>

        <div class="achievement-card-wrapper" data-category="seni">
            <div class="achievement-image-container">
                <div class="achievement-image-overlay">
                    <svg class="achievement-image-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="achievement-badge-category">Seni & Budaya</span>
            </div>
            <div class="achievement-content-area">
                <div class="achievement-date-text">
                    📅 15 Juli 2024
                </div>
                <h3 class="achievement-title-heading">Juara Tari Tradisional Nasional</h3>
                <p class="achievement-description-text">
                    Kelompok tari SMA Negeri 1 memenangkan kompetisi tari tradisional tingkat nasional.
                </p>
                <div class="achievement-medal-display">
                    <div class="medal-icon-circle">
                        <svg class="medal-icon-svg" viewBox="0 0 24 24">
                            <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                        </svg>
                    </div>
                    <span class="medal-type-label">Medali Emas</span>
                </div>
            </div>
        </div>

        <!-- More cards as per original truncated content -->
    </section>

    <section class="cta-join-section">
        <div class="cta-content-inner">
            <h2 class="cta-main-text">Bergabunglah Bersama Kami</h2>
            <p class="cta-sub-text">
                Raih prestasi gemilang dan wujudkan impianmu di SMA Negeri 1. Jadilah bagian dari keluarga besar kami!
            </p>
            <div class="cta-section">
                <button class="cta-action-button">Daftar Sekarang</button>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
    // Override CTA button behavior for galeri page
    document.addEventListener('DOMContentLoaded', () => {
        const ctaButton = document.querySelector('.cta-action-button');
        if (ctaButton) {
            // Remove existing event listeners to avoid conflicts
            ctaButton.replaceWith(ctaButton.cloneNode(true));
            const newCtaButton = document.querySelector('.cta-action-button');
            newCtaButton.addEventListener('click', () => {
                window.location.href = '{{ url('/contact') }}';
            });
        }

        // Tambahan: Logika pencarian tanpa mengubah file lain
        const searchInput = document.querySelector('.search-box input');
        const cards = document.querySelectorAll('.achievement-card-wrapper');

        if (searchInput && cards.length > 0) {
            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase();
                cards.forEach(card => {
                    const title = card.querySelector('.achievement-title-heading')?.textContent.toLowerCase() || '';
                    const description = card.querySelector('.achievement-description-text')?.textContent.toLowerCase() || '';
                    const category = card.getAttribute('data-category').toLowerCase();
                    const matches = title.includes(query) || description.includes(query) || category.includes(query);
                    card.style.display = matches ? '' : 'none';
                });
            });

            // Handle initial query if from URL (e.g., ?q=matematika)
            const urlParams = new URLSearchParams(window.location.search);
            const initialQuery = urlParams.get('q');
            if (initialQuery) {
                searchInput.value = initialQuery;
                searchInput.dispatchEvent(new Event('input'));
            }
        }
    });
</script>
@endpush
@endsection