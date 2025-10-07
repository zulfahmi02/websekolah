@extends('layouts.main')
@section('struktur-page-wrapper')

<div class="struktur-page-wrapper">
    <!-- Header -->
    <header class="struktur-header-section">
        <h1 class="struktur-title-main">Struktur Organisasi</h1>
        <p class="struktur-description-intro">
            Pengelola dan pengurus SMA Negeri 1 yang berkomitmen untuk memberikan pendidikan terbaik dan pelayanan optimal kepada seluruh siswa.
        </p>
    </header>

    <!-- Kepala Sekolah -->
    <section class="kepala-sekolah-container">
        <div class="kepala-sekolah-card">
            <div class="kepala-photo-wrapper">
                <div class="kepala-photo-circle">
                    <svg class="kepala-photo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="kepala-badge-position">Kepala Sekolah</div>
            </div>
            <h2 class="kepala-name-text">Dr. Ahmad Suryanto, M.Pd</h2>
            <p class="kepala-nip-text">NIP: 196805121990031005</p>
            <div class="kepala-quote-box">
                <p class="kepala-quote-text">
                    "Memimpin dengan hati, mendidik dengan dedikasi, dan membentuk generasi unggul untuk masa depan bangsa."
                </p>
            </div>
        </div>
    </section>

    <!-- Wakil Kepala Sekolah -->
    <section class="organization-chart-area">
        <h2 class="chart-section-title">Wakil Kepala Sekolah</h2>
        <div class="wakil-kepala-grid">
            <div class="wakil-position-card">
                <div class="wakil-avatar-box">
                    <svg class="wakil-avatar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div class="wakil-role-label">Kurikulum</div>
                <h3 class="wakil-name-display">Dra. Siti Nurhaliza</h3>
                <p class="wakil-nip-display">NIP: 197203151995122001</p>
            </div>

            <div class="wakil-position-card">
                <div class="wakil-avatar-box">
                    <svg class="wakil-avatar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="wakil-role-label">Kesiswaan</div>
                <h3 class="wakil-name-display">Bambang Prasetyo, S.Pd</h3>
                <p class="wakil-nip-display">NIP: 197506202000121003</p>
            </div>

            <div class="wakil-position-card">
                <div class="wakil-avatar-box">
                    <svg class="wakil-avatar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="wakil-role-label">Sarana Prasarana</div>
                <h3 class="wakil-name-display">Ir. Rahmat Hidayat</h3>
                <p class="wakil-nip-display">NIP: 197809102002121004</p>
            </div>

            <div class="wakil-position-card">
                <div class="wakil-avatar-box">
                    <svg class="wakil-avatar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="wakil-role-label">Humas</div>
                <h3 class="wakil-name-display">Dewi Kartika, M.Pd</h3>
                <p class="wakil-nip-display">NIP: 198204152005012002</p>
            </div>
        </div>
    </section>

    <!-- Staff Tata Usaha -->
    <section class="department-section-wrapper">
        <h2 class="department-category-title">Tata Usaha</h2>
        <div class="department-staff-grid">
            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Kepala Tata Usaha</div>
                    <h4 class="staff-name-label">Hendra Gunawan, S.Sos</h4>
                    <p class="staff-nip-label">NIP: 197108152000031002</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Bendahara</div>
                    <h4 class="staff-name-label">Ratna Sari, S.E</h4>
                    <p class="staff-nip-label">NIP: 197905232003122001</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Staff Administrasi</div>
                    <h4 class="staff-name-label">Andi Prasetya</h4>
                    <p class="staff-nip-label">NIP: 198301102008011003</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Staff Perpustakaan</div>
                    <h4 class="staff-name-label">Maya Sari, S.IP</h4>
                    <p class="staff-nip-label">NIP: 198507152010012002</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Staff Laboratorium</div>
                    <h4 class="staff-name-label">Rudi Hartono, S.Si</h4>
                    <p class="staff-nip-label">NIP: 198612202012011001</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Staff IT</div>
                    <h4 class="staff-name-label">Agus Setiawan, S.Kom</h4>
                    <p class="staff-nip-label">NIP: 199002102015011002</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Komite Sekolah -->
    <section class="komite-highlight-section">
        <h2 class="komite-section-header">Komite Sekolah</h2>
        <div class="komite-members-grid">
            <div class="komite-member-box">
                <div class="komite-avatar-container">
                    <svg class="komite-avatar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="komite-info-content">
                    <div class="komite-role-text">Bendahara</div>
                    <h4 class="komite-name-text">Hj. Fatimah Zahra, S.Pd</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Koordinator Bidang Studi -->
    <section class="department-section-wrapper">
        <h2 class="department-category-title">Koordinator Bidang Studi</h2>
        <div class="department-staff-grid">
            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Matematika & IPA</div>
                    <h4 class="staff-name-label">Dr. Hartono, M.Si</h4>
                    <p class="staff-nip-label">NIP: 196909151994031003</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Bahasa Indonesia</div>
                    <h4 class="staff-name-label">Dra. Sri Mulyani</h4>
                    <p class="staff-nip-label">NIP: 197105201996032002</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Bahasa Inggris</div>
                    <h4 class="staff-name-label">John Anderson, M.A</h4>
                    <p class="staff-nip-label">NIP: 197803122002121001</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">IPS & Sejarah</div>
                    <h4 class="staff-name-label">Prof. Sumarno, M.Pd</h4>
                    <p class="staff-nip-label">NIP: 196712101992031004</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">Seni & Olahraga</div>
                    <h4 class="staff-name-label">Rudi Setiawan, S.Pd</h4>
                    <p class="staff-nip-label">NIP: 198206152006041002</p>
                </div>
            </div>

            <div class="staff-member-card">
                <div class="staff-avatar-circle">
                    <svg class="staff-avatar-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="staff-info-block">
                    <div class="staff-position-title">TIK & Komputer</div>
                    <h4 class="staff-name-label">Eko Prasetyo, S.Kom</h4>
                    <p class="staff-nip-label">NIP: 198905102015011001</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="struktur-stats-container">
        <div class="stat-box-item">
            <div class="stat-icon-holder">
                <svg class="stat-icon-graphic" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div class="stat-value-number">85+</div>
            <div class="stat-label-description">Tenaga Pendidik</div>
        </div>

        <div class="stat-box-item">
            <div class="stat-icon-holder">
                <svg class="stat-icon-graphic" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div class="stat-value-number">25+</div>
            <div class="stat-label-description">Staff Karyawan</div>
        </div>

        <div class="stat-box-item">
            <div class="stat-icon-holder">
                <svg class="stat-icon-graphic" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div class="stat-value-number">36</div>
            <div class="stat-label-description">Rombongan Belajar</div>
        </div>

        <div class="stat-box-item">
            <div class="stat-icon-holder">
                <svg class="stat-icon-graphic" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div class="stat-value-number">15+</div>
            <div class="stat-label-description">Mata Pelajaran</div>
        </div>
    </section>
</div>

@endsection