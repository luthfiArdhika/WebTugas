@extends('layouts.main')

@section('title', 'Tentang Kami')

@section('content')

    {{-- 1. Header Halaman (Banner Gedung) --}}
    <header class="page-header">
        {{-- Pastikan nama file gambar ini benar --}}
        <img src="{{ asset('images/studytour.png') }}" alt="Tentang Kami Background" class="page-header-bg">
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1>TENTANG KAMI</h1>
        </div>
    </header>

    {{-- 2. Konten Profil, Visi, Misi --}}
    <section class="profile-section">
        <div class="profile-content">
            <h2>Profil</h2>
            <p class="description">
                Didirikan pada tahun 2018, ini membuktikan bahwa INAKLUG merupakan konsultan pendidikan internasional yang berpengalaman, terbesar, terpercaya, dan juga memiliki jam terbang tinggi untuk melayani para anak-anak muda Indonesia untuk menuntut ilmu di berbagai negara maju dunia.
            </p>

            <div class="profile-images">
                {{-- Ganti nama file gambar ini sesuai aset Anda --}}
                <img src="{{ asset('images/visi.png') }}" alt="Profil Inaklug 1">
                <img src="{{ asset('images/misi.png') }}" alt="Profil Inaklug 2">
            </div>

            <div class="visi-misi">
                <div class="visi">
                    <h3>Visi</h3>
                    <p>
                        Membangun Sumber Daya Indonesia yang mempunyai daya saing tinggi, tangguh secara internasional untuk menghadapi persaingan di era globalisasi serta membangun karakter pemimpin Indonesia masa depan yang tangguh, mandiri, dan profesional.
                    </p>
                </div>
                <div class="misi">
                    <h3>Misi</h3>
                    <p>
                        Membangun Sumber Daya Indonesia yang mempunyai daya saing tinggi, tangguh secara internasional untuk menghadapi persaingan di era globalisasi serta membangun karakter pemimpin Indonesia masa depan yang tangguh, mandiri, dan profesional.
                    </p>
                </div>
            </div>

            <div class="profile-button-container">
                <a href="#" class="btn-layanan">Layanan Kami</a>
            </div>

        </div>
    </section>

    {{-- 3. TAMBAHKAN BAGIAN HUBUNGI KAMI DI SINI --}}
    @include('sections.contact')

@endsection