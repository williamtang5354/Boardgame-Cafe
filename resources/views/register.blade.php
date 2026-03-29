@extends('layouts.app')

@section('title', 'Register — Dragon Roll Cafe')

@section('content')

<div class="max-w-lg mx-auto bg-white rounded-2xl shadow p-8">

    <h1 class="text-2xl font-bold text-amber-900 mb-2">Create Your Account</h1>
    <p class="text-stone-500 mb-6 text-sm">Join Dragon Roll Cafe and start reserving your game sessions.</p>

    {{-- Show validation errors --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 rounded-lg p-4 mb-6 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf

        {{-- Last Name --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                   required />
        </div>

        {{-- First Name --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                   required />
        </div>

        {{-- Mailing Address --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="mailing_address">Mailing Address</label>
            <input type="text" id="mailing_address" name="mailing_address" value="{{ old('mailing_address') }}"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                   required />
        </div>

        {{-- Phone --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="phone">Contact Phone Number</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                   required />
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                   required />
        </div>

        {{-- Password --}}
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1" for="password">Password <span class="text-stone-400 font-normal">(min. 8 characters)</span></label>
            <input type="password" id="password" name="password"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                   required />
        </div>

        {{-- Buttons --}}
        <div class="flex gap-3">
            <button type="submit"
                    class="flex-1 bg-amber-700 text-white py-2 rounded-xl font-semibold hover:bg-amber-800 transition">
                Register
            </button>
            <button type="reset"
                    class="flex-1 bg-stone-100 text-stone-700 py-2 rounded-xl font-semibold hover:bg-stone-200 transition">
                Clear
            </button>
        </div>
    </form>

    {{-- Navigation links --}}
    <div class="mt-6 text-sm text-center text-stone-500 flex justify-center gap-4">
        <a href="/" class="hover:text-amber-700">← Back to Home</a>
        <a href="/login" class="hover:text-amber-700">Already a member? Login</a>
    </div>

</div>

@endsection
