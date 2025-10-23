@extends('layouts.app')

@section('title', 'Pengelolaan Tugas')

@section('content')
<h1 class="text-2xl font-bold text-blue-700 mb-6">Pengelolaan</h1>

<div class="bg-white shadow rounded-xl p-6 mb-6">
    <h2 class="text-lg font-semibold text-indigo-700 mb-4">Progress Tugas</h2>
    <p class="mb-2">{{ $progress['selesai'] }} dari {{ $progress['total'] }} tugas sudah dikumpulkan</p>
    <div class="w-full bg-gray-200 rounded-full h-4">
        <div class="bg-green-500 h-4 rounded-full" style="width: {{ ($progress['selesai'] / $progress['total']) * 100 }}%"></div>
    </div>
</div>

<div class="bg-white shadow rounded-xl p-6 mb-6">
    <h2 class="text-lg font-semibold text-indigo-700 mb-4">Pengelolaan Mata Kuliah</h2>
    <table class="min-w-full bg-white border rounded-xl">
        <thead class="bg-indigo-600 text-white">
            <tr>
                <th class="p-4 text-left">Nama Mata Kuliah</th>
                <th class="p-4 text-left">Dosen Pengampu</th>
                <th class="p-4 text-left">SKS</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mataKuliah as $mk)
            <tr class="border-b hover:bg-indigo-50 transition">
                <td class="p-4">{{ $mk['nama'] }}</td>
                <td class="p-4">{{ $mk['dosen'] }}</td>
                <td class="p-4">{{ $mk['sks'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="bg-white shadow rounded-xl p-6 mb-6">
    <h2 class="text-lg font-semibold text-indigo-700 mb-4">Daftar Tugas</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border rounded-xl">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-4 text-left">Mata Kuliah</th>
                    <th class="p-4 text-left">Judul</th>
                    <th class="p-4 text-left">Deadline</th>
                    <th class="p-4 text-left">Jam</th>
                    <th class="p-4 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tugas as $item)
                <tr class="border-b hover:bg-blue-50 transition">
                    <td class="p-4">{{ $item['matkul'] }}</td>
                    <td class="p-4 font-medium">{{ $item['judul'] }}</td>
                    <td class="p-4">{{ $item['deadline'] }}</td>
                    <td class="p-4">{{ $item['jam'] }}</td>
                    <td class="p-4">
                        @if ($item['status'] === 'Belum Kumpul')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm font-semibold">{{ $item['status'] }}</span>
                        @else
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm font-semibold">{{ $item['status'] }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
