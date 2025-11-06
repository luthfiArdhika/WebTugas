<nav class="navbar">

    <div class="logo-container">
        <div class="logo-icon">
            <img src="{{ asset('images/inaklug.png') }}" alt="Inaklug Icon">
        </div>
        <div class="logo">Inaklug</div>
    </div>
    
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a></li>
        <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a></li>
        <li><a href="{{ route('articles') }}" class="{{ request()->routeIs('articles') ? 'active' : '' }}">Artikel</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Hubungi Kami</a></li>
    </ul>
    
    <div class="navbar-right">
        <div class="search-container">
            <form class="search-form d-flex align-items-center" role="search">
                <i class="bi bi-search search-icon"></i>
                <input class="form-control" type="search" placeholder="Ketik pencarian" aria-label="Search">
            </form>
        </div>
        
        <a href="#" class="btn-daftar">DAFTAR ON-LINE</a>

        <div class="hamburger-icon">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
</nav>

<div class="mobile-menu">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a>
    <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a>
    <a href="{{ route('articles') }}" class="{{ request()->routeIs('articles') ? 'active' : '' }}">Artikel</a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Hubungi Kami</a>
</div>