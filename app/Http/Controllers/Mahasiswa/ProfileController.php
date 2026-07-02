<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Menampilkan form lengkapi profil
     */
    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        return view('mahasiswa.profile.create', compact('mahasiswa'));
    }

    /**
     * Menyimpan profil
     */
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim,' . Auth::user()->mahasiswa->id,
            'major' => 'required',
            'semester' => 'required|integer|min:1|max:14',
            'university' => 'required',
            'birth_date' => 'required|date',
            'bio' => 'required|max:500',
            'link' => 'nullable|url',
            'video' => 'nullable|url',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $mahasiswa = Auth::user()->mahasiswa;

        $foto = $mahasiswa->foto;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('profile', 'public');
        }

        $mahasiswa->update([
            'nim' => $request->nim,
            'major' => $request->major,
            'semester' => $request->semester,
            'university' => $request->university,
            'birth_date' => $request->birth_date,
            'bio' => $request->bio,
            'video' => $request->video,
            'link' => $request->link,
            'foto' => $foto,
            'profile_completed' => true,
        ]);

        return redirect()->route('skill.create');
    }
}
