{{-- resources/views/sections/article-list.blade.php --}}
<section class="article-list-section">
    <div class="article-list-container">
        <div class="article-list-grid">
    
            {{-- Card 1 (Tiruan dari gambar 'plant') --}}
            <div class="article-list-card">
                {{-- Kita pakai gambar yang sudah ada --}}
                <img src="{{ asset('images/korona.png') }}" alt="Artikel 1"> 
                <div class="article-list-content">
                    <h3>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h3>
                    <p class="date">Selasa, 18 Feb 2020 12:01 WIB</p>
                </div>
            </div>
    
            {{-- Card 2 (Tiruan dari gambar 'htw') --}}
            <div class="article-list-card">
                {{-- Kita pakai logo htw yang sudah ada --}}
                <img src="{{ asset('images/htw.png') }}" alt="Artikel 2" style="object-fit: contain; height: 220px; padding: 30px; box-sizing: border-box; background: #f9f9f9;">
                <div class="article-list-content">
                    <h3>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h3>
                    <p class="date">Senin, 17 Feb 2020 10:30 WIB</p>
                </div>
            </div>
    
        </div>
    </div>
</section>