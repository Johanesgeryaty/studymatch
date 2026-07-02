<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman registrasi
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi mahasiswa
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        DB::beginTransaction();

        try {
            // Buat akun user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password, // otomatis di-hash karena casts()
                'role' => 'mahasiswa',
            ]);

            // Buat data mahasiswa
            Mahasiswa::create([
                'user_id' => $user->id,
                'profile_completed' => false,
            ]);

            DB::commit();

            // Login otomatis
            Auth::login($user);

            return redirect()->route('profile.create');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Registrasi gagal.');
            //  dd($e->getMessage());
        }
    }
}
