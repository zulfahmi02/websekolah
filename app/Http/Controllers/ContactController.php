<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // Validasi berdasarkan tipe form
        $formType = $request->input('form_type');
        
        if ($formType === 'registration') {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|regex:/^[0-9]{10,13}$/',
                'grade' => 'required|in:10,11,12',
                'message' => 'nullable|string|max:2000',
            ]);

            // Simulasi penyimpanan data pendaftaran
            // Untuk implementasi nyata, simpan ke database atau kirim email
            // Contoh penyimpanan ke database:
            /*
            \App\Models\Registration::create($request->all());
            */
            
            // Simulasi pengiriman email
            /*
            Mail::to('info@sman1.sch.id')->send(new \App\Mail\RegistrationForm($request->all()));
            */

            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran Anda telah diterima. Kami akan menghubungi Anda segera!'
            ]);
        }

        // Logika untuk form kontak (kode asli)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Simulasi pengiriman email atau penyimpanan data
        // Untuk email nyata, gunakan Mail::to()->send()
        // Contoh:
        /*
        Mail::to('info@sman1.sch.id')->send(new \App\Mail\ContactForm($request->all()));
        */

        return response()->json([
            'success' => true,
            'message' => 'Pesan Anda telah terkirim. Kami akan segera menghubungi Anda!'
        ]);
    }
}