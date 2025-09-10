<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - AcademyCodes</title>
    
    <!-- CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    @yield('styles')
</head>
<body>
    @if(request()->is('login/*'))
        <!-- Sidebar untuk halaman member -->
        @include('login.sidebar-template')
    @else
        <!-- Navbar untuk halaman publik -->
        @include('layouts.navigation')
    @endif
    
    <!-- Content -->
    @yield('content')
    
    @unless(request()->is('login/*'))
        <!-- Footer hanya untuk halaman publik -->
        @include('layouts.footer')
    @endunless
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    @yield('scripts')
</body>
</html>
