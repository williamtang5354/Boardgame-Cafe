<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Dragon Roll Cafe')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-amber-50 text-stone-800 font-sans">

    {{-- Navigation bar --}}
    <nav class="bg-amber-900 text-amber-50 px-6 py-3 flex items-center justify-between shadow-md">
        <a href="/" class="text-xl font-bold tracking-wide">🎲 Dragon Roll Cafe</a>
        <div class="flex gap-4 text-sm">
            <a href="/" class="hover:text-amber-300">Home</a>
            <a href="/register" class="hover:text-amber-300">Register</a>
            @if(session('member_id'))
                <a href="/reserve" class="hover:text-amber-300">Reserve</a>
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="hover:text-amber-300">Logout</button>
                </form>
            @else
                <a href="/login" class="hover:text-amber-300">Login</a>
            @endif
        </div>
    </nav>

    {{-- Page content --}}
    <main class="max-w-4xl mx-auto px-4 py-10">
        @yield('content')
    </main>

    <footer class="text-center text-sm text-stone-500 py-6 mt-10 border-t border-amber-200">
        &copy; {{ date('Y') }} Dragon Roll Cafe. All rights reserved.
    </footer>

</body>
</html>
