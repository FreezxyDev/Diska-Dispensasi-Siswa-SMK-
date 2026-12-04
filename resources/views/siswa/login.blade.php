<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

        <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400&family=Coustard&family=Sanchez&display=swap" rel="stylesheet">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#EBF4DD">

    <title>Diska • Login Siswa</title>

    <link rel="icon"
          type="image/x-icon"
          href="{{ asset('logo.ico') }}">

    <link rel="stylesheet"
          href="{{ asset('css/diska.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ICON -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- PWA: manifest, theme-color, iOS support --}}
    @include('partials.pwa-head')
</head>

<body>

    <div class="page-wrap">

        <div class="login-container">

            <!-- LOGO -->
            <div class="logo-icon">
                <img src="{{ asset('logo.ico') }}" alt="" class="logo-icon">
            </div>

            <!-- NAMA -->
            <h1 class="logo-name">
                DISKA
            </h1>

            <p class="logo-sub">
                Dispensasi Akademik
            </p>

            <!-- JUDUL -->
            <div class="judul">
                Selamat Datang <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--warna-aksen)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;"><path d="M7 11.5c1-1 2 .5 3 0s2-1.5 3-.5 2 1 3 0"/><circle cx="12" cy="12" r="10" stroke-opacity=".4"/></svg>
            </div>

            <p class="logo-sub" style="margin-bottom: 25px;">
                Masuk menggunakan akun siswa kamu
            </p>


            <!-- FORM -->
            <form method="POST"
                  action="/login-siswa">

                @csrf

                <!-- NIS -->
                <div class="field">

                    <label>
                        NIS
                    </label>

                    <div class="input-wrap">

                        <i class="fa-solid fa-id-card"></i>

                        <input type="text"
                               name="nis"
                               placeholder="Nomor Induk Siswa"
                               required
                               autocomplete="off">

                    </div>

                </div>

                <!-- PASSWORD -->
                <div class="field">

                    <label>
                        Password
                    </label>

                    <div class="input-wrap">

                        <i class="fa-solid fa-lock"></i>

                        <input type="password"
                               name="password"
                               placeholder="Masukkan password"
                               required>

                    </div>

                </div>

                <!-- BUTTON -->
                <button type="submit"
                        class="tmbl-login">

                    <i class="fa-solid fa-right-to-bracket"></i>
                    Masuk

                </button>

            </form>

                        <!-- ERROR ALERT -->
            @if(session('error'))
            <script>
                Swal.fire({
                    toast: true,
                    position: 'top',
                    icon: 'error',
                    title: "{{ session('error') }}",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            </script>
            @endif


            <!-- SWITCH -->
            <div class="switch-link">

                Login sebagai guru?

                <a href="{{ route('login.guru') }}">
                    Klik di sini
                </a>

            </div>

            <!-- FOOTER -->
            <div class="footer-text">

                © {{ date('Y') }}
                DISKA · SMKN 11 Bandung

            </div>

        </div>

    </div>

    {{-- PWA: service worker, banner install, toast online/offline --}}
    @include('partials.pwa-scripts')

</body>
</html>