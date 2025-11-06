{{-- resources/views/sections/articles.blade.php --}}
<section class="articles-section">
    <h2>Artikel Terbaru</h2>

    <div class="articles-grid">
        <div class="article-card">
            <img src="{{ asset('images/studijerman.png') }}" alt="Artikel 1">
            <div class="article-content">
                <h3>5 Fakta yang Harus Kamu Ketahui Sebelum Studi ke Jerman</h3>
            </div>
        </div>

        <div class="article-card">
            <img src="{{ asset('images/korona.png') }}" alt="Artikel 2">
            <div class="article-content">
                <h3>Uni Eropa Menghadapi Virus Korona</h3>
            </div>
        </div>

        <div class="article-card">
            <img src="{{ asset('images/bahasajerman.png') }}" alt="Artikel 3">
            <div class="article-content">
                <h3>Belajar Bahasa Jerman Bersama Goethe Institut</h3>
            </div>
        </div>

        <div class="article-card">
            <img src="{{ asset('images/gatescambride.png') }}" alt="Artikel 4">
            <div class="article-content">
                <h3>Apa Itu Gates Cambridge? Yuk Cari Tahu</h3>
            </div>
        </div>
    </div>

    <a href="#" class="btn-lainnya">LAINNYA</a>
</section>