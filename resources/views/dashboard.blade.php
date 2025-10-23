@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h2 class="text-3xl font-bold text-blue-700 mb-6">Selamat datang, {{ $username }}!</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        @foreach($statistik as $index => $item)
        @php
            $colors = ['bg-blue-100 text-blue-800', 'bg-red-100 text-red-800', 'bg-green-100 text-green-800', 'bg-indigo-100 text-indigo-800'];
        @endphp
        <div class="p-5 rounded-xl shadow border {{ $colors[$index] }}">
            <h3 class="text-lg font-semibold">{{ $item['label'] }}</h3>
            <p class="text-4xl font-bold">{{ $item['jumlah'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="bg-white p-6 rounded-xl shadow border mb-10">
        <h3 class="text-xl font-bold text-blue-700 mb-4">Tugas Terdekat</h3>
        <div class="space-y-4">
            @foreach($tugasTerdekat as $tugas)
            <div class="border-l-4 border-blue-500 pl-4">
                <p class="font-semibold text-gray-800">{{ $tugas['judul'] }}</p>
                <p class="text-sm text-gray-600">Deadline: {{ $tugas['deadline'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow border mb-10">
        <h3 class="text-xl font-bold text-blue-700 mb-4">Pengumuman Penting</h3>
        <ul class="list-disc pl-5 space-y-2 text-gray-700">
            @foreach($pengumuman as $item)
            <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
