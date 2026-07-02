<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect ke Google
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Callback dari Google
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            DB::beginTransaction();

            $user = User::where('email', $googleUser->getEmail())->first();

            // Jika email belum ada
            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'role' => 'mahasiswa',
                ]);

                Mahasiswa::create([
                    'user_id' => $user->id,
                    'profile_completed' => false,
                ]);
            } else {
                // Jangan izinkan admin login menggunakan Google
                if ($user->role === 'admin') {
                    DB::rollBack();

                    return redirect()->route('login')->with('error', 'Admin tidak diperbolehkan login menggunakan Google.');
                }

                // Simpan google_id jika sebelumnya registrasi manual
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->getId(),
                    ]);
                }
            }

            DB::commit();

            Auth::login($user);

            if (!$user->mahasiswa->profile_completed) {
                return redirect()->route('profile.create');
            }

            if ($user->skills()->count() == 0) {
                return redirect()->route('skill.create');
            }

            return redirect()->route('mahasiswa.dashboard');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('login')->with('error', $e->getMessage());
        }
    }
}
