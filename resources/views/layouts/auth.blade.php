<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') | Hotel Ujikom</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom right, #f8f9fa, #e9ecef);
      font-family: 'Inter', sans-serif;
    }
    .card { border-radius: 1rem; }
  </style>
</head>
<body>
  @yield('content')
</body>
</html>
