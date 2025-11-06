<?php

namespace App\Http\Controllers; // <-- JANGAN DIHAPUS

// Tiga baris 'use' ini WAJIB ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class ContactFormController extends Controller
{
    /**
     * Tampilkan halaman formulir kontak.
     */
    public function show()
    {
        // Hanya menampilkan view 'pages.contact'
        return view('pages.contact');
    }

    /**
     * Tangani pengiriman formulir.
     */
    public function send(Request $request)
    {
        // 1. Validasi input formulir (Nama, Email, Pesan, dan Captcha)
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'pesan' => 'required|string',
            'g-recaptcha-response' => 'required', // Memastikan Captcha diisi
        ]);

        // 2. Validasi Token reCAPTCHA ke Google
        $token = $request->input('g-recaptcha-response');
        $secretKey = env('RECAPTCHA_SECRET_KEY'); // Ambil Kunci Rahasia dari .env

        $response = Http::asForm()
        ->withoutVerifying()
        ->post('https://www.google.com/recaptcha/api/siteverify', [
       
            'secret' => $secretKey,
            'response' => $token,
            'remoteip' => $request->ip(),
        ]);

        $responseData = $response->json();

        // 3. Periksa hasil validasi
        if (!$responseData['success']) {
            // Jika validasi Google gagal, kirim error kembali ke formulir
            throw ValidationException::withMessages([
                'g-recaptcha-response' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.'
            ]);
        }

        // --- JIKA CAPTCHA BERHASIL ---
        
        // 4. (Logika Anda di sini)
        // ... (Nanti Anda bisa tambahkan kode untuk kirim email di sini) ...
        
        // 5. Kembalikan ke halaman dengan pesan sukses
        return redirect()->back()->with('success', 'Pesan Anda berhasil terkirim!');
    }
}