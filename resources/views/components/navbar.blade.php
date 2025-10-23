<nav class="bg-blue-700 text-white px-6 py-4 shadow flex justify-between items-center">
    <div class="text-xl font-bold tracking-wide">Tugasyee</div>
    <div class="flex items-center space-x-4">
        <a href="{{ route('dashboard', ['username' => request()->query('username')]) }}"
           class="{{ request()->is('dashboard') ? 'bg-white text-blue-700 px-3 py-2 rounded font-semibold' : 'hover:bg-blue-600 px-3 py-2 rounded' }}">
            Dashboard
        </a>

        <a href="{{ route('pengelolaan', ['username' => request()->query('username')]) }}"
           class="{{ request()->is('pengelolaan') ? 'bg-white text-blue-700 px-3 py-2 rounded font-semibold' : 'hover:bg-blue-600 px-3 py-2 rounded' }}">
            Pengelolaan
        </a>

        <a href="{{ route('profile', ['username' => request()->query('username')]) }}"
           class="{{ request()->is('profile') ? 'bg-white text-blue-700 px-3 py-2 rounded font-semibold' : 'hover:bg-blue-600 px-3 py-2 rounded' }}">
            Profil
        </a>

        <a href="{{ route('login', ['logout' => true]) }}"
           onclick="return confirm('Yakin ingin logout?')"
           class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded font-semibold">
            Logout
        </a>
    </div>
</nav>
