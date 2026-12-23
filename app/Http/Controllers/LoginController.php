<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache; // Import Cache
use App\Models\User;

class LoginController extends Controller
{
    // Fungsi untuk menampilkan halaman login
    public function login()
    {
        if (Auth::check()) {
            return redirect('master');
        } else {
            return view('login');
        }
    }

    // Fungsi untuk menampilkan halaman registrasi
    public function registrasi()
    {
        if (Auth::check()) {
            return redirect('master');
        } else {
            return view('registrasi');
        }
    }

    // Fungsi untuk memproses login
    public function actionLogin(Request $request)
    {
        $data = [
            'email' => $request->input('email'),
        ];

        $user = User::where('email', $data['email'])->first();

        if ($user) {
            // Mendapatkan jumlah percobaan login yang gagal dari Cache
            $loginAttemptsKey = 'login_attempts_' . $user->id;
            $attempts = Cache::get($loginAttemptsKey, 0);

            // Memeriksa apakah pengguna diblokir karena terlalu banyak percobaan gagal
            $blockTimeKey = $loginAttemptsKey . '_block_time';
            $blockTime = Cache::get($blockTimeKey);

            // Jika pengguna diblokir dan waktu blokir belum selesai
            if ($blockTime && now()->timestamp < $blockTime) {
                $remainingTime = $blockTime - now()->timestamp;
                Session::flash('error', 'Anda telah salah memasukkan password sebanyak 5 kali. Silakan coba lagi dalam ' . $remainingTime . ' detik.');
                return redirect()->route('login');
            }

            // Jika password benar
            if (Hash::check($request->input('password'), $user->password)) {
                Auth::login($user); // Login user secara manual
                Cache::forget($loginAttemptsKey); // Menghapus jumlah percobaan login setelah berhasil
                Cache::forget($blockTimeKey); // Menghapus waktu blokir setelah berhasil login
                return redirect('/master');
            } else {
                // Jika password salah
                $attempts++;
                Cache::put($loginAttemptsKey, $attempts, now()->addMinutes(1)); // Menyimpan jumlah percobaan login

                if ($attempts >= 5) {
                    Cache::put($blockTimeKey, now()->addMinutes(1)->timestamp, now()->addMinutes(1)); // Menyimpan waktu blokir
                    Session::flash('error', 'Anda telah salah memasukkan password sebanyak 5 kali. Silakan coba lagi dalam 60 detik.');
                } else {
                    Session::flash('error', 'Password Anda salah.');
                }

                return redirect()->route('login');
            }
        } else {
            Session::flash('error', 'Email yang anda masukan salah.');
            return redirect()->route('login');
        }
    }

    // Fungsi untuk memproses registrasi
    
    public function create(Request $request)
    {
        // Simpan input ke session untuk menjaga input jika ada error
        Session::flash('name', $request->name);
        Session::flash('email', $request->email);
        Session::flash('NoHp', $request->NoHp);
        Session::flash('Alamat', $request->Alamat);

        // Validasi input
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'NoHp' => 'required|numeric',
            'Alamat' => 'required',
            'password' => 'required|min:6',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan email yang valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'NoHp.required' => 'Nomor HandPhone wajib diisi.',
            'NoHp.numeric' => 'Nomor HandPhone harus berupa angka.',
            'Alamat.required' => 'Alamat wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        // Simpan data ke database dengan tambahan kolom `role` default
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'NoHp' => $request->NoHp,
            'Alamat' => $request->Alamat,
        ]);
        
        

        // Set pesan sukses dan redirect ke halaman login
        Session::flash('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->route('login');
    }

    // Fungsi untuk logout
    public function actionLogout()
    {
        Auth::logout();
        return redirect('/');
    }
}
