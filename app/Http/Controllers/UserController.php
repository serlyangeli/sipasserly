<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'siswa')->latest()->paginate(10);
        return view('admin.users.index', compact('students'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'student_id' => 'required|string|unique:users',
            'class' => 'required|string',
            'phone' => 'required|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'student_id' => $request->student_id,
            'class' => $request->class,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        if ($user->role !== 'siswa') {
            abort(403);
        }
        
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->role !== 'siswa') {
            abort(403);
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'student_id' => 'required|string|unique:users,student_id,' . $user->id,
            'class' => 'required|string',
            'phone' => 'required|string',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'student_id' => $request->student_id,
            'class' => $request->class,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Password berhasil direset.');
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'siswa') {
            abort(403);
        }
        
        if ($user->complaints()->count() > 0) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus siswa yang masih memiliki pengaduan.');
        }
        
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Siswa berhasil dihapus.');
    }
}