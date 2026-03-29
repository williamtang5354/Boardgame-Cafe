@extends('layouts.app')

@section('title', 'Login Failed — Dragon Roll Cafe')

@section('content')

<div class="max-w-md mx-auto text-center bg-white rounded-2xl shadow p-10">

    <div class="text-6xl mb-4">🎲</div>
    <h1 class="text-2xl font-bold text-red-700 mb-3">Your Dice Roll Failed!</h1>
    <p class="text-stone-600 mb-2">The dungeon master has rejected your entry.</p>
    <p class="text-stone-500 text-sm mb-8">Wrong email or password — try rolling again.</p>

    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="/login"
           class="bg-amber-700 text-white px-6 py-2 rounded-xl font-semibold hover:bg-amber-800 transition">
            Try Again
        </a>
        <a href="/"
           class="bg-stone-100 text-stone-700 px-6 py-2 rounded-xl font-semibold hover:bg-stone-200 transition">
            Back to Home
        </a>
    </div>

</div>

@endsection
