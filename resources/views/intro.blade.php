@extends('layouts.app')

@section('title', 'Dragon Roll Cafe — Home')

@section('content')

{{-- Hero section --}}
<div class="text-center mb-10">
    <div class="text-7xl mb-4">🎲</div>
    <h1 class="text-4xl font-bold text-amber-900 mb-2">Dragon Roll Cafe</h1>
    <p class="text-lg text-amber-700 italic">"Where every roll begins an adventure."</p>
</div>

{{-- Cafe description --}}
<div class="bg-white rounded-2xl shadow p-8 mb-8">
    <h2 class="text-2xl font-semibold text-amber-800 mb-4">Welcome to Dragon Roll Cafe</h2>
    <p class="mb-4 leading-relaxed">
        Nestled in the heart of the city, <strong>Dragon Roll Cafe</strong> is a fantasy-themed boardgame haven
        where adventurers of all kinds gather for epic tabletop quests. Whether you are a seasoned strategist
        or a first-time explorer, our cozy cafe offers the perfect setting for your next great adventure.
    </p>
    <p class="mb-4 leading-relaxed">
        We host over <strong>300 boardgames</strong> spanning strategy, cooperative play, party games, and classic
        favourites. Choose from our Standard Tables for casual sessions, Premium Tables with extra storage and
        padded seating, or book one of our legendary <strong>Private Gaming Rooms</strong> — including the infamous
        Dragon's Den, The Vault, and the Starship — for a fully immersive experience.
    </p>
    <p class="leading-relaxed">
        Fuel your quest with our handcrafted drinks and snacks, served by our friendly crew of dungeon masters
        and baristas. From morning roll-outs to late-night campaigns, Dragon Roll Cafe is open every day
        with three time slots: <strong>10:00–12:00</strong>, <strong>14:00–16:00</strong>, and <strong>18:00–21:00</strong>.
    </p>
</div>

{{-- Game of the Month --}}
<div class="bg-amber-100 border border-amber-300 rounded-2xl p-6 mb-8">
    <h3 class="text-xl font-semibold text-amber-900 mb-2">🏆 Game of the Month</h3>
    <p class="text-amber-800"><strong>Wingspan</strong> — A beautiful engine-building game where you attract birds to your wildlife preserve. Perfect for 1–5 players. Ask our staff for a quick tutorial!</p>
</div>

{{-- Call to action buttons --}}
<div class="flex flex-col sm:flex-row gap-4 justify-center">
    <a href="/register"
       class="bg-amber-700 text-white text-center px-8 py-3 rounded-xl font-semibold hover:bg-amber-800 transition">
        Join as a Member
    </a>
    <a href="/login"
       class="bg-white border-2 border-amber-700 text-amber-700 text-center px-8 py-3 rounded-xl font-semibold hover:bg-amber-50 transition">
        Login to Reserve
    </a>
</div>

@endsection
