<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PembimbingController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        
        // Ambil siswa yang dibimbing oleh pembimbing ini
        $siswaIds = Auth::user()->siswaList()->pluck('id');
        
        // Ambil semua siswa PKL yang dibimbing
        $siswas = User::whereIn('id', $siswaIds)->get();
        
        // Ambil data absensi berdasarkan tanggal
        $attendances = Attendance::whereDate('date', $date)
            ->whereIn('user_id', $siswaIds)
            ->with('user')
            ->get();

        return view('pembimbing.index', compact('siswas', 'attendances', 'date'));
    }

    public function rekap(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subMonths(3)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        
        // Ambil siswa yang dibimbing
        $siswaIds = Auth::user()->siswaList()->pluck('id');
        $siswas = User::whereIn('id', $siswaIds)->get();
        
        // Ambil absensi dalam periode
        $attendances = Attendance::whereBetween('date', [$startDate, $endDate])
            ->whereIn('user_id', $siswaIds)
            ->with('user')
            ->orderBy('date', 'desc')
            ->get();

        return view('pembimbing.rekap', compact('siswas', 'attendances', 'startDate', 'endDate'));
    }

    public function updatePesan(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);
        
        $request->validate([
            'pesan' => 'nullable|string|max:500'
        ]);

        $attendance->pesan = $request->pesan;
        $attendance->save();

        return back()->with('success', 'Pesan berhasil diupdate!');
    }

    public function tandaiAlpa(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date'
        ]);

        // Cek apakah sudah ada absensi
        $exists = Attendance::where('user_id', $request->user_id)
            ->whereDate('date', $request->date)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Absensi untuk tanggal ini sudah ada!');
        }

        // Buat record alpa
        Attendance::create([
            'user_id' => $request->user_id,
            'date' => $request->date,
            'status' => 'alpa',
            'pesan' => 'Ditandai alpa oleh pembimbing'
        ]);

        return back()->with('success', 'Siswa berhasil ditandai alpa!');
    }
}