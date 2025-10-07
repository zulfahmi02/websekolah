@extends('layouts.main')

@section('contact-page-wrapper')
<div class="contact-page-wrapper">
    <!-- Header -->
    <header class="contact-header-section">
        <h1 class="contact-title-main">Hubungi Kami</h1>
        <p class="contact-description-intro">
            Kami siap menjawab pertanyaan Anda dan memberikan informasi terkait SMA Negeri 1. Silakan hubungi kami melalui form di bawah ini atau melalui kontak resmi kami.
        </p>
    </header>

    <!-- Contact Form -->
    <section class="contact-form-container">
        <h2 class="form-section-title">Kirim Pesan Anda</h2>
        <form id="contact-form" action="{{ url('/contact/submit') }}" method="POST">
            @csrf
            <input type="hidden" name="form_type" value="contact">
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-input" placeholder="Masukkan nama Anda" required>
            </div>
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="Masukkan email Anda" required>
            </div>
            <div class="form-group">
                <label for="message" class="form-label">Pesan</label>
                <textarea id="message" name="message" class="form-textarea" placeholder="Tulis pesan Anda" rows="5" required></textarea>
            </div>
            <button type="submit" class="form-submit-button">Kirim Pesan</button>
        </form>
        <div id="form-message" class="form-message"></div>
    </section>

    <!-- Registration Form -->
    <section class="registration-form-container">
        <h2 class="form-section-title">Form Pendaftaran</h2>
        <p class="form-description">
            Isi form berikut untuk mendaftar sebagai calon siswa SMA Negeri 1. Kami akan menghubungi Anda untuk informasi lebih lanjut.
        </p>
        <form id="registration-form" action="{{ url('/contact/submit') }}" method="POST">
            @csrf
            <input type="hidden" name="form_type" value="registration">
            <div class="form-group">
                <label for="reg_name" class="form-label">Nama Lengkap</label>
                <input type="text" id="reg_name" name="name" class="form-input" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label for="reg_email" class="form-label">Email</label>
                <input type="email" id="reg_email" name="email" class="form-input" placeholder="Masukkan email" required>
            </div>
            <div class="form-group">
                <label for="reg_phone" class="form-label">Nomor Telepon</label>
                <input type="tel" id="reg_phone" name="phone" class="form-input" placeholder="Masukkan nomor telepon" required pattern="[0-9]{10,13}">
            </div>
            <div class="form-group">
                <label for="reg_grade" class="form-label">Kelas yang Diminati</label>
                <select id="reg_grade" name="grade" class="form-input" required>
                    <option value="" disabled selected>Pilih kelas</option>
                    <option value="10">Kelas 10</option>
                    <option value="11">Kelas 11</option>
                    <option value="12">Kelas 12</option>
                </select>
            </div>
            <div class="form-group">
                <label for="reg_message" class="form-label">Pesan Tambahan</label>
                <textarea id="reg_message" name="message" class="form-textarea" placeholder="Tulis pesan atau informasi tambahan" rows="5"></textarea>
            </div>
            <button type="submit" class="form-submit-button">Daftar Sekarang</button>
        </form>
        <div id="reg-form-message" class="form-message"></div>
    </section>

    <!-- Contact Information -->
    <section class="contact-info-container">
        <h2 class="info-section-title">Informasi Kontak</h2>
        <div class="contact-info-grid">
            <div class="contact-info-item">
                <div class="contact-icon-wrapper">
                    <svg class="contact-icon-graphic" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="contact-info-text">
                    <h3 class="contact-info-title">Alamat</h3>
                    <p>Jl. Pendidikan No. 123, Jakarta Selatan</p>
                </div>
            </div>
            <div class="contact-info-item">
                <div class="contact-icon-wrapper">
                    <svg class="contact-icon-graphic" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <div class="contact-info-text">
                    <h3 class="contact-info-title">Telepon</h3>
                    <p>(021) 1234-5678</p>
                </div>
            </div>
            <div class="contact-info-item">
                <div class="contact-icon-wrapper">
                    <svg class="contact-icon-graphic" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="contact-info-text">
                    <h3 class="contact-info-title">Email</h3>
                    <p>info@sman1.sch.id</p>
                </div>
            </div>
            <div class="contact-info-item">
                <div class="contact-icon-wrapper">
                    <svg class="contact-icon-graphic" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="contact-info-text">
                    <h3 class="contact-info-title">Jam Operasional</h3>
                    <p>Senin - Jumat: 07.00 - 16.00</p>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
// Existing contact form script
document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formMessage = document.getElementById('form-message');
    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        formMessage.style.color = data.success ? 'green' : 'red';
        formMessage.textContent = data.message;
        if (data.success) {
            form.reset();
        }
    })
    .catch(error => {
        formMessage.style.color = 'red';
        formMessage.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
        console.error('Error:', error);
    });
});

// New registration form script
document.getElementById('registration-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formMessage = document.getElementById('reg-form-message');
    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        formMessage.style.color = data.success ? 'green' : 'red';
        formMessage.textContent = data.message;
        if (data.success) {
            form.reset();
        }
    })
    .catch(error => {
        formMessage.style.color = 'red';
        formMessage.textContent = 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.';
        console.error('Error:', error);
    });
});
</script>
@endpush
@endsection