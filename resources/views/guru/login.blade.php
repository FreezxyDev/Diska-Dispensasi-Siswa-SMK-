<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

        <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400&family=Coustard&family=Sanchez&display=swap" rel="stylesheet">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <meta name="theme-color"
          content="#EBF4DD">

    <title>Diska  • Login Guru</title>

    <link rel="icon"
          type="image/x-icon"
          href="{{ asset('logo.ico') }}">

    <link rel="stylesheet"
          href="{{ asset('css/diska.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
                Login Guru <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--warna-aksen)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>

            <p class="logo-sub" style="margin-bottom: 25px;">
                Masuk menggunakan NIP dan password
            </p>

            <!-- FORM -->
            <form method="POST"
                  action="/login-guru">
                @csrf

                <!-- NIP -->
                <div class="field">

                    <label>
                        NIP
                    </label>

                    <div class="input-wrap">

                        <i class="fa-solid fa-id-badge"></i>

                        <input type="text"
                               name="nip"
                               placeholder="Nomor Induk Pegawai"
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

                Login sebagai siswa?

                <a href="{{ route('login.siswa') }}">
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
</body>
</html>