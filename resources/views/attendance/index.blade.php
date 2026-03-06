<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Absensi Siswa PKL') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    ❌ {{ session('error') }}
                </div>
            @endif

            <!-- Info Jam Absensi -->
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                ℹ️ <strong>Jam Absensi:</strong> 00:00 - 23:59 WIB<br>
                ℹ️ <strong>Lokasi:</strong> Absensi HADIR hanya bisa dilakukan di area kampus (radius 50m)
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    
                    @if($sudahAbsenHariIni)
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                            ⚠️ Anda sudah mengisi absensi hari ini. Tidak bisa mengisi lagi.
                        </div>
                    @elseif(!$dalamJamAbsensi)
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            ⛔ Absensi hanya bisa dilakukan antara jam 00:00 - 23:59 WIB!
                        </div>
                    @else
                        <!-- Form Isi Absensi -->
                        <h3 class="text-lg font-semibold mb-4">Isi Absensi Hari Ini</h3>
                        <form method="POST" action="{{ route('attendance.store') }}" id="formAbsensi" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                                <input type="text" value="{{ date('d/m/Y') }}" disabled
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status Kehadiran *</label>
                                <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                    <option value="hadir">✅ Hadir (Wajib di kampus)</option>
                                    <option value="izin">📝 Izin</option>
                                    <option value="sakit">🏥 Sakit</option>
                                </select>
                            </div>

                            <div id="divKeterangan" style="display: none;">
                                <label class="block text-sm font-medium text-gray-700">Keterangan (Wajib untuk Izin/Sakit) *</label>
                                <textarea name="keterangan" id="keterangan" rows="3" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" 
                                    placeholder="Tulis alasan izin atau sakit..."></textarea>
                            </div>

                            <!-- Hidden fields untuk GPS -->
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">

                            <div id="statusGPS" class="text-sm text-gray-600">
                                📍 Mendapatkan lokasi Anda...
                            </div>

                            <button type="submit" id="btnSubmit" disabled
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:bg-gray-400 disabled:cursor-not-allowed">
                                Simpan Absensi
                            </button>
                        </form>
                    @endif

                </div>
            </div>

            <!-- Riwayat Absensi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Riwayat Absensi Saya</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pesan Pembimbing</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($attendances as $attendance)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($attendance->date)->format('d/m/Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->waktu_absen ? \Carbon\Carbon::parse($attendance->waktu_absen)->format('H:i') : '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $attendance->status == 'hadir' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $attendance->status == 'izin' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $attendance->status == 'sakit' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $attendance->status == 'alpa' ? 'bg-red-100 text-red-800' : '' }}">
                                                {{ ucfirst($attendance->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">{{ $attendance->keterangan ?? '-' }}</td>
                                        <td class="px-6 py-4">{{ $attendance->pesan_guru ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            Belum ada data absensi
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Show/hide keterangan berdasarkan status
        document.getElementById('status').addEventListener('change', function() {
            const divKeterangan = document.getElementById('divKeterangan');
            const inputKeterangan = document.getElementById('keterangan');
            
            if (this.value === 'izin' || this.value === 'sakit') {
                divKeterangan.style.display = 'block';
                inputKeterangan.required = true;
            } else {
                divKeterangan.style.display = 'none';
                inputKeterangan.required = false;
            }
        });

        // Dapatkan lokasi GPS
        const statusGPS = document.getElementById('statusGPS');
        const btnSubmit = document.getElementById('btnSubmit');
        const inputLat = document.getElementById('latitude');
        const inputLon = document.getElementById('longitude');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    inputLat.value = position.coords.latitude;
                    inputLon.value = position.coords.longitude;
                    statusGPS.innerHTML = '✅ Lokasi berhasil didapatkan';
                    statusGPS.className = 'text-sm text-green-600';
                    btnSubmit.disabled = false;
                },
                function(error) {
                    statusGPS.innerHTML = '❌ Gagal mendapatkan lokasi. Pastikan GPS aktif dan izinkan akses lokasi!';
                    statusGPS.className = 'text-sm text-red-600';
                    btnSubmit.disabled = true;
                }
            );
        } else {
            statusGPS.innerHTML = '❌ Browser Anda tidak support GPS!';
            statusGPS.className = 'text-sm text-red-600';
        }
    </script>
</x-app-layout>