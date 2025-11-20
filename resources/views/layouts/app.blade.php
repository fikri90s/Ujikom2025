<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') | Hotel Ujikom</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { font-family: 'Inter', sans-serif; background: #f9f7f4; }
    .btn-login { background-color: #8d6e63; color: #fff; border-radius: 25px; transition: 0.3s; }
    .btn-login:hover { background-color: #70574e; color: #fff; }
    .navbar { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 600; color: #2c3e50; }
    .nav-link { color: #2c3e50; font-weight: 500; margin: 0 10px; transition: 0.3s; }
    .nav-link:hover { color: #8d6e63; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">Hotel Ujikom</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">


        @guest
        <li class="nav-item ms-3">
          <a href="{{ route('login.show') }}" class="btn btn-login">Login</a>
        </li>
        @endguest

        @auth
        <li class="nav-item ms-3">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-login">Logout</button>
          </form>
        </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container my-5">
  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
