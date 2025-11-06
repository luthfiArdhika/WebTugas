import './bootstrap';

/* Letakkan kode ini di file JS Anda 
  atau di dalam tag <script> di file Blade.
*/
document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Pilih tombol hamburger
    const hamburger = document.querySelector('.hamburger-icon');
    
    // 2. Pilih menu mobile
    const mobileMenu = document.querySelector('.mobile-menu');

    // 3. Tambahkan 'event listener' saat hamburger diklik
    hamburger.addEventListener('click', function () {
        
        // 4. Tambah/hapus class 'active' pada menu
        mobileMenu.classList.toggle('active');
        
        // 5. (Opsional) Beri animasi 'X' pada hamburger
        hamburger.classList.toggle('active');
    });
});