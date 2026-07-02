<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['mahasiswa.userSkills.skillCategory']);

        /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        /*
    |--------------------------------------------------------------------------
    | FILTER ROLE
    |--------------------------------------------------------------------------
    */

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        /*
    |--------------------------------------------------------------------------
    | ORDER
    |--------------------------------------------------------------------------
    */

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create() {}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',

            'email' => 'required|email|unique:users,email',

            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make($request->password),

            // Admin hanya boleh membuat akun Admin
            'role' => 'admin',
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function show($id) {}

    public function edit(User $user)
    {
        $user->load('mahasiswa.userSkills.skillCategory');

        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        // Hanya akun admin yang boleh diedit
        if ($user->role !== 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'Data mahasiswa tidak dapat diedit oleh admin.');
        }

        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('admin.users.index')

            ->with('success', 'User berhasil dihapus.');
    }
}
