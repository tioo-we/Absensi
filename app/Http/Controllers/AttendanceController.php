<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Koordinat kampus (ganti dengan koordinat kampus Anda)
    const KAMPUS_LATITUDE = -7.327791886106627;  // Contoh: koordinat Tasikmalaya
    const KAMPUS_LONGITUDE = 108.22701326529385;
    const RADIUS_METER = 50; // Radius 500 meter dari kampus

    // Jam absensi (format 24 jam)
    const JAM_MULAI = '00:00';
    const JAM_SELESAI = '23:59';

    // Halaman isi absensi
    public function index()
    {
        $attendances = Attendance::where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->get();
        
        // Cek apakah sudah absen hari ini
        $sudahAbsenHariIni = Attendance::where('user_id', Auth::id())
            ->whereDate('date', Carbon::today())
            ->exists();

        // Cek apakah sedang dalam jam absensi
        $waktuSekarang = Carbon::now()->format('H:i');
        $dalamJamAbsensi = $waktuSekarang >= self::JAM_MULAI && $waktuSekarang <= self::JAM_SELESAI;

        return view('attendance.index', compact('attendances', 'sudahAbsenHariIni', 'dalamJamAbsensi'));
    }

    // Simpan absensi
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'status' => 'required|in:hadir,izin,sakit',
            'keterangan' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Cek apakah sudah absen hari ini
        $exists = Attendance::where('user_id', Auth::id())
            ->whereDate('date', Carbon::today())
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Anda sudah mengisi absensi hari ini!');
        }
 
        // Cek jam absensi
        $waktuSekarang = Carbon::now();
        $jamMulai = Carbon::createFromFormat('H:i', self::JAM_MULAI);
        $jamSelesai = Carbon::createFromFormat('H:i', self::JAM_SELESAI);

        if (!$waktuSekarang->between($jamMulai, $jamSelesai)) {
            return redirect()->back()->with('error', 'Absensi hanya bisa dilakukan antara jam ' . self::JAM_MULAI . ' - ' . self::JAM_SELESAI . '!');
        }

        // Validasi lokasi (hanya untuk status HADIR)
        if ($request->status === 'hadir') {
            $jarak = $this->hitungJarak(
                $request->latitude,
                $request->longitude,
                self::KAMPUS_LATITUDE,
                self::KAMPUS_LONGITUDE
            );

            if ($jarak > self::RADIUS_METER) {
                return redirect()->back()->with('error', 'Anda berada di luar area kampus! Jarak: ' . round($jarak) . ' meter dari kampus. Absensi HADIR hanya bisa dilakukan di kampus.');
            }
        }

        // Simpan absensi
        Attendance::create([
            'user_id' => Auth::id(),
            'date' => Carbon::today(),
            'waktu_absen' => Carbon::now()->format('H:i:s'),
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->back()->with('success', 'Absensi berhasil disimpan!');
    }

    // Fungsi untuk menghitung jarak antara 2 koordinat (Haversine Formula)
    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Radius bumi dalam meter

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // Hasil dalam meter
    }
}