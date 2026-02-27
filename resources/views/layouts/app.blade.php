<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting System</title>
    @vite('resources/css/app.css') <!-- Tailwind CSS via Vite -->
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white shadow p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="font-bold text-xl text-gray-800">E-Voting</a>

            <div class="space-x-3 flex items-center">
                @guest
                    <a href="{{ route('login') }}" class="px-4 py-2 text-blue-600 hover:underline">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-green-600 hover:underline">Register</a>
                @else
                    <span class="px-4 py-2 text-gray-700">Hi, {{ auth()->user()->name }}</span>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-purple-600 hover:underline">Dashboard</a>
                        <a href="{{ route('admin.results') }}" class="px-4 py-2 text-purple-600 hover:underline">Results</a>
                    @else
                        <a href="{{ route('vote.index') }}" class="px-4 py-2 text-blue-600 hover:underline">Vote</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors">
                            Logout
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-inner text-center py-4 mt-auto">
        <span class="text-gray-500 text-sm">© {{ date('Y') }} E-Voting System</span>
    </footer>

    @vite('resources/js/app.js') <!-- Tailwind JS via Vite -->
</body>
</html>