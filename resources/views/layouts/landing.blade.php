<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Labkom - Landing Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e3f2fd 0%, #fff 100%);
      min-height: 100vh;
    }
  </style>
</head>
<body>
  @yield('content')
  <footer class="text-center py-4 mt-5" style="background: linear-gradient(90deg, #1976d2 0%, #4fc3f7 100%); color: #fff;">
    Sistem Penjadwalan Laboratorium &copy; {{ date('Y') }}
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
