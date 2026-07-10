@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-5 gap-5 mb-8">
    <div class="bg-white rounded-xl shadow p-5 text-center">
        <div class="text-3xl font-bold text-primary">{{ $totalLaporan }}</div>
        <div class="text-gray-500 mt-1">Total Laporan</div>
    </div>
    <div class="bg-yellow-50 rounded-xl shadow p-5 text-center">
        <div class="text-3xl font-bold text-yellow-600">{{ $laporanMenunggu }}</div>
        <div class="text-gray-500 mt-1">Menunggu</div>
    </div>
    <div class="bg-blue-50 rounded-xl shadow p-5 text-center">
        <div class="text-3xl font-bold text-blue-600">{{ $laporanDiproses }}</div>
        <div class="text-gray-500 mt-1">Diproses</div>
    </div>
    <div class="bg-green-50 rounded-xl shadow p-5 text-center">
        <div class="text-3xl font-bold text-green-600">{{ $laporanSelesai }}</div>
        <div class="text-gray-500 mt-1">Selesai</div>
    </div>
    <div class="bg-red-50 rounded-xl shadow p-5 text-center">
        <div class="text-3xl font-bold text-red-600">{{ $laporanDitolak }}</div>
        <div class="text-gray-500 mt-1">Ditolak</div>
    </div>
</div>

<div class="bg-white rounded-xl shadow">
    <div class="p-5 border-b">
        <h3 class="font-bold text-lg">Laporan Terbaru</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm">Kode</th>
                    <th class="px-4 py-3 text-left text-sm">Nama</th>
                    <th class="px-4 py-3 text-left text-sm">Jenis</th>
                    <th class="px-4 py-3 text-left text-sm">Status</th>
                    <th class="px-4 py-3 text-left text-sm">Tanggal</th>
                    <th class="px-4 py-3 text-left text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanTerbaru as $item)
                <tr class="border-b">
                    <td class="px-4 py-3 text-sm">{{ $item->kode_laporan }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->nama }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->jenis }}</td>
                    <td class="px-4 py-3 text-sm">
                        @php
                            $statusClass = [
                                'menunggu' => 'bg-yellow-500',
                                'diproses' => 'bg-blue-500',
                                'selesai' => 'bg-green-500',
                                'ditolak' => 'bg-red-500'
                            ][$item->status] ?? 'bg-gray-500';
                        @endphp
                        <span class="{{ $statusClass }} text-white text-xs px-2 py-1 rounded-full">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm">{{ $item->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-sm">
                        <a href="{{ url('/admin/laporan/' . $item->id) }}" class="text-primary hover:underline">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-3 text-center text-gray-500">Belum ada laporan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection