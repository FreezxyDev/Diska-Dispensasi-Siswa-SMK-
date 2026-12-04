<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <meta name="theme-color"
          content="#EBF4DD">

    <title>Diska • Login Admin</title>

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
                <img src="{{ asset('logo.ico') }}" alt="Logo DISKA" class="logo-icon">
            </div>

            <!-- NAMA -->
            <h1 class="logo-name">
                DISKA
            </h1>

            <p class="logo-sub">
                Portal Administrator
            </p>

            <!-- JUDUL -->
            <div class="judul">
                Login Admin
            </div>

            <p class="logo-sub" style="margin-bottom: 25px;">
                Masuk menggunakan akun administrator
            </p>

            <!-- FORM -->
            <form method="POST"
                  action="/admin/login">

                @csrf

                <!-- USERNAME -->
                <div class="field">

                    <label>
                        Username
                    </label>

                    <div class="input-wrap">

                        <i class="fa-solid fa-user-shield"></i>

                        <input type="text"
                               name="username"
                               placeholder="Masukkan username"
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
                    Login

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


            <!-- FOOTER -->
            <div class="footer-text">

                © {{ date('Y') }}
                DISKA · SMKN 11 Bandung

            </div>

        </div>

    </div>

</body>
</html>