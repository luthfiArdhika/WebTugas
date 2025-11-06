{{-- resources/views/sections/contact-form.blade.php --}}
<section class="contact-form-section">
    <div class="contact-form-container">
        <h2>KIRIM PESAN</h2>

        @if(session('success'))
            <div style="background: #e0fbe0; color: #148014; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('contact.send') }}" method="POST">
            @csrf
            <div class="form-grid">
                
                <div class="form-group">
                    <label for="nama">Nama*</label>
                    <input type="text" id="nama" name="nama" required>
                </div>

                <div class="form-group">
                    <label for="email">Email*</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="perusahaan">Perusahaan/Organisasi</label>
                    <input type="text" id="perusahaan" name="perusahaan">
                </div>

                <div class="form-group">
                    <label for="telepon">Telepon</label>
                    <input type="text" id="telepon" name="telepon">
                </div>

                <div class="form-group full-width">
                    <label for="pesan">Isi Pesan*</label>
                    <textarea id="pesan" name="pesan" required></textarea>
                </div>

                <div class="form-footer full-width">
                    
                    <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                    
                    @error('g-recaptcha-response')
                        <div class="text-danger" style="color: red; font-size: 14px; margin-top: 10px;">
                            {{ $message }}
                        </div>
                    @enderror

                    <button type="submit" class="btn-kirim">
                        <span>KIRIM PESAN</span>
                    </button>
                </div>
            </div>
        </form>
        <div class="location-list-container">
            <h2>LOKASI KAMI</h2>
    
            <div class="location-item">
                <h3>Kantor Pusat</h3>
                <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
                <p>Phone: (6285) 286754052 - Fax: (6285) 286754052</p>
                <p>Hotline: +6285286754052 / +6285286754052</p>
            </div>
    
            <div class="location-item">
                <h3>Kantor Cabang</h3>
                <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
                <p>Phone: (6285) 286754052 - Fax: (6285) 286754052</p>
                <p>Hotline: +6285286754052 / +6285286754052</p>
            </div>
        </div>
        
    </div>
</section>