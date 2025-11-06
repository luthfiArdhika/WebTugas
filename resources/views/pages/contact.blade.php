@extends('layouts.main')

@section('title', 'Hubungi Kami')

@section('content')

    {{-- 1. Header Halaman (Sesuai Gambar Anda) --}}
    <header class="page-header">
        
        {{-- GANTI NAMA GAMBAR INI (becak/trishaw) SESUAI FILE ANDA --}}
        <img src="{{ asset('images/becak.png') }}" alt="Hubungi Kami Background" class="page-header-bg">
        
        <div class="page-header-overlay"></div>
        
        <div class="page-header-content">
            <h1>HUBUNGI KAMI</h1>
        </div>
    </header>

    {{-- 2. Form Kirim Pesan (BARU) --}}
    @include('sections.contact-form')



@endsection