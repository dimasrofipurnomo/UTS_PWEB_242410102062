@extends('layouts.app')

@section('title', 'Login')

@section('content')
<h1 class="text-2xl font-bold text-blue-700 mb-6">Login</h1>

<div class="bg-white shadow rounded-xl p-6 max-w-md mx-auto">
    @if (session('error'))
        <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="username" class="block font-semibold">Username</label>
            <input type="text" name="username" id="username" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label for="password" class="block font-semibold">Password</label>
            <input type="password" name="password" id="password" class="w-full border rounded px-3 py-2" required>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Masuk
        </button>
    </form>
</div>
@endsection
