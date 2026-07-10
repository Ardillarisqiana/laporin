@extends('admin.layout')

@section('title', 'Kelola Laporan')

@section('content')
<div class="bg-white rounded-xl shadow">
    <div class="p-5 border-b">
        <h3 class="font-bold text-lg">Semua Laporan</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm">ID</th>
                    <th class="px-4 py-3 text-left text-sm">Kode</th>
                    <th class="px-4 py-3 text-left text-sm">Nama</th>
                    <th class="px-4 py-3 text-left text-sm">No HP</th>
                    <th class="px-4 py-3 text-left text-sm">Jenis</th>
                    <th class="px-4 py-3 text-left text-sm">Status</th>
                    <th class="px-4 py-3 text-left text-sm">Tanggal</th>
                    <th class="px-4 py-3 text-left text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $item)
                <tr class="border-b">
                    <td class="px-4 py-3 text-sm">{{ $item->id }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->kode_laporan }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->nama }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->no_hp }}</td>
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
                    <td class="px-4 py-3 text-sm">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-sm">
                        <a href="{{ url('/admin/laporan/' . $item->id) }}" class="text-primary hover:underline">
                            Ubah Status
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-3 text-center text-gray-500">Belum ada laporan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">
        {{ $laporan->links() }}
    </div>
</div>
@endsection