<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Photography Management - Dashboard</title>

  <!-- Favicons -->
  <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon/favicon.ico') }}" />
  <link
    rel="icon"
    type="image/png"
    sizes="32x32"
    href="{{ asset('images/favicon/favicon-32x32.png') }}" />
  <!-- <link
    rel="icon"
    type="image/png"
    sizes="16x16"
    href="{{ asset('images/favicon/favicon-32x16.png') }}" />
  <link
    rel="apple-touch-icon"
    sizes="180x180"
    href="{{ asset('images/favicon/apple-touch-icon.png') }}" /> -->

  <!-- Local FontAwesome -->
  <link rel="stylesheet" href="{{ asset('fontawesome/css/fontawesome.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('fontawesome/css/solid.min.css') }}" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  <script src="{{ asset('js/modal.js') }}"></script>
</head>

<body>
  <header id="header">
    <div class="header-container">
      <div class="header-logo-section">
        <a href="dashboard.html" class="logo-link">
          <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="logo-image" />
          <span class="logo-text">Photography Management</span>
        </a>
      </div>
      @if(Auth::check())
      <div class="header-user">
        <span class="welcome-text">Welcome, {{ Auth::user()->name }}</span>
        <form action="/logout" method="post">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn-logout">
            <i class="fa fa-sign-out-alt"></i>
            <span class="btn-text">Logout</span>
          </button>
        </form>
      </div>
      @elseif (!request()->is('login'))
        <a href="/login">
          <button type="submit" class="btn-logout">
            <i class="fa fa-sign-out-alt"></i>
            <span class="btn-text">Back to login</span>
          </button>
        </a>
      @endif
    </div>
  </header>

  <main>
    {{ $slot }}
  </main>

  <footer id="footer">
    <div class="footer-copyright">&copy; 2025 Photography Management</div>
  </footer>
</body>

</html>