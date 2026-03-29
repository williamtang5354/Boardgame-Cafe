@extends('layouts.app')

@section('title', 'Login — Dragon Roll Cafe')

@section('content')

<div class="max-w-md mx-auto bg-white rounded-2xl shadow p-8">

    <h1 class="text-2xl font-bold text-amber-900 mb-2">Login to Reserve</h1>
    <p class="text-stone-500 mb-6 text-sm">Enter your credentials to book your game session.</p>

    {{-- Success message after registration --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-300 text-green-700 rounded-lg p-4 mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 rounded-lg p-4 mb-6 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                   required />
        </div>

        {{-- Password --}}
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1" for="password">Password</label>
            <input type="password" id="password" name="password"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                   required />
        </div>

        <button type="submit"
                class="w-full bg-amber-700 text-white py-2 rounded-xl font-semibold hover:bg-amber-800 transition">
            Login
        </button>
    </form>

    {{-- Navigation links --}}
    <div class="mt-6 text-sm text-center text-stone-500 flex justify-center gap-4">
        <a href="/" class="hover:text-amber-700">← Back to Home</a>
        <a href="/register" class="hover:text-amber-700">New here? Register</a>
    </div>

</div>

@endsection
