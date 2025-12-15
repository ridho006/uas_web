<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Manajemen Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white min-h-screen">
            <div class="p-4">
                <h1 class="text-xl font-bold">Manajemen Produk</h1>
            </div>
            <nav class="mt-4">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-700">Dashboard</a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('jenis_produk.index') }}" class="block px-4 py-2 hover:bg-gray-700">Jenis Produk</a>
                    <a href="{{ route('produk.index') }}" class="block px-4 py-2 hover:bg-gray-700">Produk</a>
                @else
                    <a href="{{ route('jenis_produk.index') }}" class="block px-4 py-2 hover:bg-gray-700">Jenis Produk</a>
                    <a href="{{ route('produk.index') }}" class="block px-4 py-2 hover:bg-gray-700">Produk</a>
                @endif
            </nav>

            <!-- Logout Button -->
            <div class="p-4 border-t border-gray-700">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" 
                    class="w-full text-left px-4 py-2 text-red-300 hover:bg-red-900 hover:text-white rounded">
                    Logout
                </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>