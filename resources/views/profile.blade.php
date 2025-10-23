@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow border mt-6">
    <h2 class="text-2xl font-bold text-blue-700 mb-6 border-b pb-2">Profil Mahasiswa</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-800">
        <div>
            <p class="font-semibold">Username:</p>
            <p>{{ $profil['username'] }}</p>
        </div>
        <div>
            <p class="font-semibold">Nama:</p>
            <p>{{ $profil['nama'] }}</p>
        </div>
        <div>
            <p class="font-semibold">NIM:</p>
            <p>{{ $profil['nim'] }}</p>
        </div>
        <div>
            <p class="font-semibold">Jurusan:</p>
            <p>{{ $profil['jurusan'] }}</p>
        </div>
        <div>
            <p class="font-semibold">Email:</p>
            <p>{{ $profil['email'] }}</p>
        </div>
    </div>
</div>
@endsection
