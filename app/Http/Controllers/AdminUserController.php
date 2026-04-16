<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        // PERBAIKAN: Ambil semua user KECUALI yang rolenya 'admin'
        // Jadi 'karyawan' dan 'programmer' akan otomatis muncul
        $query = User::where('role', '!=', 'admin');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        $users = $query->latest()->paginate(4)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        // Proteksi: Jangan sampai Admin ikut dinonaktifkan
        if ($user->role === 'admin') {
            return back()->with('error', 'Status Admin tidak dapat diubah.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "User berhasil {$status}.");
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        
        // Proteksi: Jangan sampai Admin ikut direset passwordnya dari halaman ini
        if ($user->role === 'admin') {
            return back()->with('error', 'Password Admin tidak dapat direset dari sini.');
        }

        $user->password = bcrypt('password123');
        $user->save();

        return back()->with('success', 'Password user direset menjadi: password123');
    }
}