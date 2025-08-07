<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryApp</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-b from-indigo-100 via-white to-purple-100 min-h-screen text-gray-800">
    {{-- Navbar --}}
    <nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-6">
            <a href="{{ route('dashboard') }}" class="text-2xl font-extrabold text-indigo-600">LaundryApp</a>
            <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-indigo-500">Dashboard</a>
            <a href="{{ route('layanans.index') }}" class="text-gray-600 hover:text-indigo-500">Layanan</a>
            <a href="{{ route('pesanans.index') }}" class="text-gray-600 hover:text-indigo-500">Pesanan</a>
        </div>
        <div class="flex items-center space-x-4">
            <span class="text-sm text-gray-600">Halo, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-500 hover:text-red-700">Logout</button>
            </form>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="p-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white shadow-inner text-center text-gray-500 py-3">
        &copy; {{ date('Y') }} <span class="font-semibold text-indigo-600">LaundryApp</span>. All rights reserved.
    </footer>
</body>
</html>
