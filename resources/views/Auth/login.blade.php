<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">

  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

  <meta name="theme-color"
        content="#1a1464">

  <title>DISKA — Admin Login</title>

  <!-- CSS -->
  <link rel="stylesheet"
        href="{{ asset('css/diska-admin.css') }}">

  <!-- SWEET ALERT -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

  <div class="card">

    <div class="header">

      <div class="logo-wrap">

        <svg width="22"
             height="22"
             viewBox="0 0 24 24"
             fill="none"
             stroke="white"
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round">

          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>

        </svg>

      </div>

      <p class="title">
        DISKA Admin
      </p>

      <p class="subtitle">
        SMK Negeri 11 Bandung
      </p>

    </div>

    <form method="POST"
          action="/admin/login">

      @csrf

      <!-- USERNAME -->
      <div class="field">

        <label for="username">
          Username
        </label>

        <div class="input-wrap">

          <svg class="field-icon"
               width="15"
               height="15"
               viewBox="0 0 24 24"
               fill="none"
               stroke="#8ba0b5"
               stroke-width="2"
               stroke-linecap="round"
               stroke-linejoin="round">

            <circle cx="12"
                    cy="8"
                    r="4"/>

            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>

          </svg>

          <input id="username"
                 type="text"
                 name="username"
                 placeholder="Username admin"
                 required>

        </div>

      </div>

      <!-- PASSWORD -->
      <div class="field">

        <label for="password">
          Password
        </label>

        <div class="input-wrap">

          <svg class="field-icon"
               width="15"
               height="15"
               viewBox="0 0 24 24"
               fill="none"
               stroke="#8ba0b5"
               stroke-width="2"
               stroke-linecap="round"
               stroke-linejoin="round">

            <rect x="3"
                  y="11"
                  width="18"
                  height="11"
                  rx="2"/>

            <path d="M7 11V7a5 5 0 0110 0v4"/>

          </svg>

          <input id="password"
                 type="password"
                 name="password"
                 placeholder="Password"
                 required>

          <button type="button"
                  class="eye-btn"
                  onclick="togglePwd()"
                  tabindex="-1">

            <svg id="eyeIcon"
                 width="15"
                 height="15"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>

              <circle cx="12"
                      cy="12"
                      r="3"/>

            </svg>

          </button>

        </div>

      </div>

      <!-- BUTTON -->
      <button type="submit"
              class="submit">

        <svg width="15"
             height="15"
             viewBox="0 0 24 24"
             fill="none"
             stroke="white"
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round">

          <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/>
          <path d="M10 17l5-5-5-5"/>
          <path d="M15 12H3"/>

        </svg>

        Masuk

      </button>

    </form>

    <p class="footer">
      © {{ date('Y') }} DISKA · SMK Negeri 11 Bandung
    </p>

  </div>

  <!-- ALERT -->
  @if(session('error'))

  <script>

    Swal.fire({
      toast: true,
      position: 'top',
      icon: 'error',
      title: "{{ session('error') }}",

      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,

      background: '#ffffff',
      color: '#19304d',

      customClass: {
        popup: 'popup-diska'
      }
    });

  </script>

  @endif

  <!-- SHOW PASSWORD -->
  <script>

    function togglePwd(){

      const input = document.getElementById('password');
      const icon  = document.getElementById('eyeIcon');

      if(input.type === 'password'){

        input.type = 'text';

        icon.innerHTML = `
          <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
          <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
          <path d="M14.12 14.12a3 3 0 01-4.24-4.24"/>
          <line x1="1" y1="1" x2="23" y2="23"/>
        `;

      }else{

        input.type = 'password';

        icon.innerHTML = `
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
          <circle cx="12" cy="12" r="3"/>
        `;
      }
    }

  </script>

</body>
</html>