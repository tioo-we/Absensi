<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Halaman daftar siswa
    public function siswa()
    {
        $siswa = User::where('role', 'siswa')
            ->with('pembimbing')
            ->latest()
            ->get();
        
        return view('admin.siswa.index', compact('siswa'));
    }

    // Form tambah siswa
    public function siswaCreate()
    {
        $pembimbing = User::where('role', 'pembimbing')->get();
        return view('admin.siswa.create', compact('pembimbing'));
    }

    // Simpan siswa baru
    public function siswaStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'pembimbing_id' => 'nullable|exists:users,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'pembimbing_id' => $request->pembimbing_id,
        ]);

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan!');
    }

    // Form edit siswa
    public function siswaEdit($id)
    {
        $siswa = User::findOrFail($id);
        $pembimbing = User::where('role', 'pembimbing')->get();
        return view('admin.siswa.edit', compact('siswa', 'pembimbing'));
    }

    // Update siswa
    public function siswaUpdate(Request $request, $id)
    {
        $siswa = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
            'pembimbing_id' => 'nullable|exists:users,id',
        ]);

        $siswa->name = $request->name;
        $siswa->email = strtolower($request->email);
        if ($request->filled('password')) {
            $siswa->password = Hash::make($request->password);
        }
        $siswa->pembimbing_id = $request->pembimbing_id;
        $siswa->save();

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Siswa berhasil diupdate!');
    }

    // Hapus siswa
    public function siswaDestroy($id)
    {
        $siswa = User::findOrFail($id);
        $siswa->delete();

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Siswa berhasil dihapus!');
    }

    // Halaman daftar pembimbing
    public function pembimbing()
    {
        $pembimbing = User::where('role', 'pembimbing')
            ->withCount('siswaList')
            ->latest()
            ->get();
        
        return view('admin.pembimbing.index', compact('pembimbing'));
    }

    // Form tambah pembimbing
    public function pembimbingCreate()
    {
        return view('admin.pembimbing.create');
    }

    // Simpan pembimbing baru
    public function pembimbingStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'password' => Hash::make($request->password),
            'role' => 'pembimbing',
        ]);

        return redirect()->route('admin.pembimbing.index')
            ->with('success', 'Pembimbing berhasil ditambahkan!');
    }

    // Form edit pembimbing
    public function pembimbingEdit($id)
    {
        $pembimbing = User::findOrFail($id);
        return view('admin.pembimbing.edit', compact('pembimbing'));
    }

    // Update pembimbing
    public function pembimbingUpdate(Request $request, $id)
    {
        $pembimbing = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
        ]);

        $pembimbing->name = $request->name;
        $pembimbing->email = strtolower($request->email);
        if ($request->filled('password')) {
            $pembimbing->password = Hash::make($request->password);
        }
        $pembimbing->save();

        return redirect()->route('admin.pembimbing.index')
            ->with('success', 'Pembimbing berhasil diupdate!');
    }

    // Hapus pembimbing
    public function pembimbingDestroy($id)
    {
        $pembimbing = User::findOrFail($id);
        $pembimbing->delete();

        return redirect()->route('admin.pembimbing.index')
            ->with('success', 'Pembimbing berhasil dihapus!');
    }

    // Halaman assign
    public function assignIndex()
    {
        $siswa = User::where('role', 'siswa')->with('pembimbing')->get();
        $pembimbing = User::where('role', 'pembimbing')->get();
        
        return view('admin.assign.index', compact('siswa', 'pembimbing'));
    }

    // Assign siswa ke pembimbing
    public function assignStore(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'pembimbing_id' => 'required|exists:users,id',
        ]);

        $siswa = User::findOrFail($request->siswa_id);
        $siswa->pembimbing_id = $request->pembimbing_id;
        $siswa->save();

        return redirect()->route('admin.assign.index')
            ->with('success', 'Siswa berhasil di-assign ke pembimbing!');
    }

    // Hapus assignment
    public function assignDestroy($id)
    {
        $siswa = User::findOrFail($id);
        $siswa->pembimbing_id = null;
        $siswa->save();

        return redirect()->route('admin.assign.index')
            ->with('success', 'Assignment berhasil dihapus!');
    }
}