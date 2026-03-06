<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Pembimbing - Kelola Absensi Siswa PKL') }}
            </h2>
            <a href="{{ route('pembimbing.rekap') }}" 
                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                📊 Rekap 3 Bulan
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            ✅ {{ session('success') }}
                        </div>
                    @endif

                    <!-- Filter Tanggal -->
                    <div class="mb-6">
                        <form method="GET" action="{{ route('pembimbing.index') }}" class="flex gap-4 items-end">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Tanggal</label>
                                <input type="date" name="date" value="{{ $date }}" 
                                    class="rounded-md border-gray-300 shadow-sm">
                            </div>
                            <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Tampilkan
                            </button>
                        </form>
                    </div>

                    <!-- Tabel Absensi -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa PKL</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pesan Pembimbing</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($siswas as $siswa)
                                    @php
                                        $attendance = $attendances->where('user_id', $siswa->id)->first();
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $siswa->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $siswa->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($attendance)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $attendance->status == 'hadir' ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ $attendance->status == 'izin' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $attendance->status == 'sakit' ? 'bg-blue-100 text-blue-800' : '' }}
                                                    {{ $attendance->status == 'alpa' ? 'bg-red-100 text-red-800' : '' }}">
                                                    {{ ucfirst($attendance->status) }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">Belum absen</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $attendance && $attendance->waktu_absen ? \Carbon\Carbon::parse($attendance->waktu_absen)->format('H:i') : '-' }}
                                        </td>
                                        <td class="px-6 py-4">{{ $attendance->keterangan ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            @if($attendance)
                                                <form method="POST" action="{{ route('pembimbing.pesan', $attendance->id) }}">
                                                    @csrf
                                                    <div class="flex gap-2">
                                                        <input type="text" name="pesan_guru" 
                                                            value="{{ $attendance->pesan_guru }}"
                                                            placeholder="Tulis pesan..."
                                                            class="rounded-md border-gray-300 shadow-sm text-sm">
                                                        <button type="submit" 
                                                            class="bg-green-500 hover:bg-green-700 text-white text-xs font-bold py-1 px-3 rounded">
                                                            Simpan
                                                        </button>
                                                    </div>
                                                </form>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if(!$attendance)
                                                <form method="POST" action="{{ route('pembimbing.alpa') }}">
                                                    @csrf
                                                    <input type="hidden" name="user_id" value="{{ $siswa->id }}">
                                                    <input type="hidden" name="date" value="{{ $date }}">
                                                    <button type="submit" 
                                                        class="bg-red-500 hover:bg-red-700 text-white text-xs font-bold py-1 px-3 rounded">
                                                        Tandai Alpa
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>