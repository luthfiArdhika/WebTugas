@extends('layouts.main')

@section('title', 'Artikel')

@section('content')

    {{-- 1. Featured Article Header --}}
    <header class="featured-article">
        <img src="{{ asset('images/pexels-photo-3184296.jpeg') }}" alt="Featured Article Background" class="featured-article-bg">
        <div class="featured-article-overlay"></div>
        <div class="featured-article-content">
            <div class="category">TIPS</div>
            <h1>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h1>
        </div>
    </header>

    {{-- 2. Promo Banner (Logo HTW) --}}
    @include('sections.promo-banner')

    {{-- 3. Daftar Artikel (Grid 2 kolom) --}}
    @include('sections.article-list')


    {{-- 5. Daftar Artikel Vertikal --}}
    @include('sections.vertical-article-list')

    {{-- 6. Pagination (BARU - Sesuai permintaan) --}}
    @include('sections.pagination')

    {{-- 7. Hubungi Kami (Sudah ada di bawah pagination) --}}
    @include('sections.contact')
@endsection