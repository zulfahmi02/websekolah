<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
{{-- @push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInputs = document.querySelectorAll('.search-box input, .mobile-search input');
        searchInputs.forEach(input => {
            input.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    const query = this.value.trim();
                    if (query === '') return;
                    // Dapatkan rute saat ini
                    const currentPath = window.location.pathname.replace(/^\/|\/$/g, '');
                    window.location.href = `/${currentPath}/search?query=${encodeURIComponent(query)}`;
                }
            });
        });
    });
</script>
@endpush --}}
<body>
    <!-- Navbar -->
    <nav>
        <div class="nav-container">
            <!-- Logo & School Name -->
            <div class="logo-section">
                <div class="logo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div class="school-info">
                    <h1>SMA Negeri 1</h1>
                    <p>Unggul dalam Prestasi</p>
                </div>
            </div>

            <!-- Desktop Menu -->
            <ul class="nav-menu">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/history') }}">History</a></li>
                <li><a href="{{ url('/visimisi') }}">Visi & Misi</a></li>
                <li><a href="{{ url('/struktur') }}">Struktur Organisasi</a></li>
                <li><a href="{{ url('/galeri') }}">Galeri Prestasi</a></li>
                <li><a href="{{ url('/contact') }}">Hubungi Kami</a></li>
            </ul>

            <!-- Search Box -->
            <div class="search-box">
                <span class="search-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" placeholder="Cari...">
            </div>

            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" onclick="toggleMenu()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <ul>
                <li><a href="{{ url('/') }}" onclick="toggleMenu()">Home</a></li>
                <li><a href="{{ url('/history') }}" onclick="toggleMenu()">History</a></li>
                <li><a href="{{ url('/visimisi') }}" onclick="toggleMenu()">Visi & Misi</a></li>
                <li><a href="{{ url('/struktur') }}" onclick="toggleMenu()">Struktur Organisasi</a></li>
                <li><a href="{{ url('/galeri') }}" onclick="toggleMenu()">Galeri Prestasi</a></li>
                <li><a href="{{ url('/contact') }}" onclick="toggleMenu()">Hubungi Kami</a></li>
            </ul>
            <div class="mobile-search">
                <span class="search-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" placeholder="Cari...">
            </div>
        </div>
    </nav>

    <div class="content-wrapper">
        @yield('home-wrapper')
        @yield('history-main-container')
        @yield('visi-misi-outer-wrapper')
        @yield('struktur-page-wrapper')
        @yield('galeri-container-main')
        @yield('contact-page-wrapper')
    </div>

    <!-- Footer -->
    <footer class="footer-main-container">
        <div class="footer-content-wrapper">
            <div class="footer-grid-layout">
                <!-- About Column -->
                <div class="footer-about-column">
                    <div class="footer-logo-wrapper">
                        <div class="footer-logo-circle">
                            <svg class="footer-logo-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h3 class="footer-school-name">SMA Negeri 1</h3>
                    </div>
                    <p class="footer-description-text">
                        Membangun generasi unggul, berkarakter, dan berprestasi untuk masa depan Indonesia yang lebih baik.
                    </p>
                    <div class="footer-social-links">
                        <div class="footer-social-icon">
                            <svg class="footer-social-svg" viewBox="0 0 24 24">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                            </svg>
                        </div>
                        <div class="footer-social-icon">
                            <svg class="footer-social-svg" viewBox="0 0 24 24">
                                <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
                            </svg>
                        </div>
                        <div class="footer-social-icon">
                            <svg class="footer-social-svg" viewBox="0 0 24 24">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                            </svg>
                        </div>
                        <div class="footer-social-icon">
                            <svg class="footer-social-svg" viewBox="0 0 24 24">
                                <path d="M21 8v13H3V8l9-6 9 6zM3 7l9-6 9 6v1l-9 5-9-5V7z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-column-section">
                    <h3 class="footer-column-title">Menu</h3>
                    <div class="footer-links-list">
                        <a href="{{ url('/') }}" class="footer-link-item">Home</a>
                        <a href="{{ url('/history') }}" class="footer-link-item">History</a>
                        <a href="{{ url('/visimisi') }}" class="footer-link-item">Visi & Misi</a>
                        <a href="{{ url('/struktur') }}" class="footer-link-item">Struktur Organisasi</a>
                        <a href="{{ url('/galeri') }}" class="footer-link-item">Galeri Prestasi</a>
                        <a href="{{ url('/contact') }}" class="footer-link-item">Hubungi Kami</a>
                    </div>
                </div>

                <!-- Program -->
                <div class="footer-column-section">
                    <h3 class="footer-column-title">Program</h3>
                    <div class="footer-links-list">
                        <a href="#" class="footer-link-item">Akademik</a>
                        <a href="#" class="footer-link-item">Ekstrakurikuler</a>
                        <a href="#" class="footer-link-item">Kelas Internasional</a>
                        <a href="#" class="footer-link-item">Beasiswa</a>
                        <a href="#" class="footer-link-item">PPDB</a>
                    </div>
                </div>

                <!-- Contact -->
                <div class="footer-column-section">
                    <h3 class="footer-column-title">Kontak</h3>
                    <div class="footer-contact-info">
                        <div class="footer-contact-item">
                            <svg class="footer-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Jl. Pendidikan No. 123, Jakarta Selatan</span>
                        </div>
                        <div class="footer-contact-item">
                            <svg class="footer-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>(021) 1234-5678</span>
                        </div>
                        <div class="footer-contact-item">
                            <svg class="footer-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>info@sman1.sch.id</span>
                        </div>
                        <div class="footer-contact-item">
                            <svg class="footer-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Senin - Jumat: 07.00 - 16.00</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom-bar">
                <p class="footer-copyright-text">
                    &copy; 2024 <a href="{{ url('/') }}">SMA Negeri 1</a>. All rights reserved. Made with ❤️ for Education
                </p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>