@extends('layouts.main')

@section('title', 'Layanan Kami')

@section('content')

    {{-- 1. Header Halaman (Banner Sunset) --}}
    <header class="page-header">
        {{-- Pastikan nama file gambar ini benar --}}
        <img src="{{ asset('images/studytour.png') }}" alt="Layanan Kami Background" class="page-header-bg">
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1>LAYANAN KAMI</h1>
        </div>
    </header>

    {{-- 2. Konten Layanan (Kita pakai ulang section 'services') --}}
    <div style="background: #ffffff; padding-top: 40px;">
        @include('sections.services')
    </div>

    {{-- 3. Section Hubungi Kami (Section 6 dari gambar Anda) --}}
    @include('sections.contact') {{-- TAMBAHKAN BARIS INI --}}

@endsection