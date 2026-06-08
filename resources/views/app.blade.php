<!doctype html>
<html lang="en" class="antialiased">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
   @vite(['resources/css/app.css','resources/js/app.js'])
   <title>TaskFlow – @yield('title', 'Todo App')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body class="bg-gray-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 font-inter">
   @include('components.navbar')

   <main class="min-h-[calc(100vh-72px)] container mx-auto px-4 py-8">
      @yield('content')
   </main>

   <footer class="text-center py-6 text-sm text-slate-500 dark:text-slate-400">
      © 2025 TaskFlow — Simple, focused task management
   </footer>

   @include('components.toast')
      @stack('scripts')
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
</body>
</html>