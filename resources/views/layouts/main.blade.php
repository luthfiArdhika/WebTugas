{{-- main.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inaklug - @yield('title', 'Kuliah dan Berkarir di Luar Negeri')</title>

    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/services.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partners.css') }}">
    <link rel="stylesheet" href="{{ asset('css/articles.css') }}"> 
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile-section.css') }}">
    <link rel="stylesheet" href="{{ asset('css/featured-article.css') }}">
    <link rel="stylesheet" href="{{ asset('css/article-list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/promo-banner.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertical-article-list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact-form.css') }}">
    
    
    {{-- CSS tambahan jika ada --}}
    @stack('styles')
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    {{-- Navbar --}}
    @include('sections.navbar')

    {{-- Konten utama --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('sections.footer')

    {{-- JS tambahan jika ada --}}
    @stack('scripts')

    @stack('scripts')
    
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</body>
</html>