@extends('layouts.main')

@section('visi-misi-outer-wrapper')

<div class="visi-misi-outer-wrapper">
    <!-- Header -->
    <header class="visi-misi-page-title">
        <h1 class="visi-misi-primary-heading">Visi & Misi</h1>
        <p class="visi-misi-subtitle-text">
            Komitmen kami dalam mewujudkan pendidikan berkualitas yang membentuk generasi unggul, berkarakter, dan siap menghadapi masa depan.
        </p>
    </header>

    <!-- Visi Section -->
    <section class="visi-display-container">
        <h2 class="visi-label-heading">
            <div class="visi-icon-badge">
                <svg class="visi-icon-graphic" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </div>
            Visi Kami
        </h2>
        <p class="visi-statement-text">
            "Menjadi Sekolah Unggulan Yang Menghasilkan Lulusan Berkualitas, Berkarakter, Berprestasi, Berwawasan Global, dan Peduli Lingkungan"
        </p>
    </section>

    <!-- Misi Section -->
    <section class="misi-content-wrapper">
        <h2 class="misi-section-heading">
            <div class="misi-icon-circle">
                <svg class="misi-icon-image" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            Misi Kami
        </h2>
        <div class="misi-list-container">
            <div class="misi-item-block">
                <div class="misi-number-box">1</div>
                <div class="misi-text-content">
                    <h3 class="misi-item-title">Pendidikan Berkualitas</h3>
                    <p class="misi-item-description">
                        Menyelenggarakan pendidikan yang berkualitas dengan menerapkan kurikulum modern, metode pembelajaran inovatif, dan penilaian berbasis kompetensi.
                    </p>
                </div>
            </div>

            <div class="misi-item-block">
                <div class="misi-number-box">2</div>
                <div class="misi-text-content">
                    <h3 class="misi-item-title">Pembentukan Karakter</h3>
                    <p class="misi-item-description">
                        Membentuk karakter siswa yang berakhlak mulia, disiplin, jujur, bertanggung jawab, dan memiliki jiwa kepemimpinan yang kuat.
                    </p>
                </div>
            </div>

            <div class="misi-item-block">
                <div class="misi-number-box">3</div>
                <div class="misi-text-content">
                    <h3 class="misi-item-title">Pengembangan Potensi</h3>
                    <p class="misi-item-description">
                        Mengembangkan potensi akademik dan non-akademik siswa melalui berbagai program ekstrakurikuler dan kegiatan pengembangan diri.
                    </p>
                </div>
            </div>

            <div class="misi-item-block">
                <div class="misi-number-box">4</div>
                <div class="misi-text-content">
                    <h3 class="misi-item-title">Wawasan Global</h3>
                    <p class="misi-item-description">
                        Membekali siswa dengan penguasaan teknologi, bahasa internasional, dan pemahaman budaya global untuk bersaing di era modern.
                    </p>
                </div>
            </div>

            <div class="misi-item-block">
                <div class="misi-number-box">5</div>
                <div class="misi-text-content">
                    <h3 class="misi-item-title">Kepedulian Lingkungan</h3>
                    <p class="misi-item-description">
                        Menanamkan kesadaran dan kepedulian terhadap lingkungan hidup melalui program green school dan pendidikan berbasis lingkungan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tujuan Section -->
    <section class="tujuan-showcase-area">
        <h2 class="tujuan-main-title">Tujuan Pendidikan</h2>
        <div class="tujuan-grid-container">
            <div class="tujuan-card-element">
                <div class="tujuan-icon-wrapper">
                    <svg class="tujuan-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="tujuan-card-heading">Prestasi Akademik</h3>
                <p class="tujuan-card-text">
                    Menciptakan lulusan dengan prestasi akademik tinggi yang mampu melanjutkan ke perguruan tinggi terkemuka.
                </p>
            </div>

            <div class="tujuan-card-element">
                <div class="tujuan-icon-wrapper">
                    <svg class="tujuan-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="tujuan-card-heading">Keunggulan Karakter</h3>
                <p class="tujuan-card-text">
                    Membentuk siswa berkarakter unggul dengan nilai-nilai religius, nasionalis, mandiri, gotong royong, dan integritas.
                </p>
            </div>

            <div class="tujuan-card-element">
                <div class="tujuan-icon-wrapper">
                    <svg class="tujuan-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="tujuan-card-heading">Literasi Digital</h3>
                <p class="tujuan-card-text">
                    Mengembangkan kemampuan literasi digital dan teknologi untuk menghadapi era revolusi industri 4.0.
                </p>
            </div>

            <div class="tujuan-card-element">
                <div class="tujuan-icon-wrapper">
                    <svg class="tujuan-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="tujuan-card-heading">Kesadaran Lingkungan</h3>
                <p class="tujuan-card-text">
                    Menumbuhkan kesadaran dan tanggung jawab siswa dalam menjaga kelestarian lingkungan dan keberlanjutan alam.
                </p>
            </div>
        </div>
    </section>

    <!-- Motto Section -->
    <section class="motto-banner-section">
        <div class="motto-label-text">MOTTO SEKOLAH</div>
        <h2 class="motto-statement-quote">"Cerdas, Berkarakter, dan Berprestasi"</h2>
    </section>
</div>

@endsection