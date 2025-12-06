<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>KopiKenangan — @yield('title','Home')</title>

  <!-- Google Font (modern) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  @vite(['resources/js/app.js','resources/css/app.css'])
  <style>body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial}</style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
  @include('partials.navbar')

  <main class="min-h-screen">
    @yield('content')
  </main>

  @include('partials.footer')

  @stack('scripts')
</body>
</html>
