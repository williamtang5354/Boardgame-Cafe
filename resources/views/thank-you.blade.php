@extends('layouts.app')

@section('title', 'Booking Confirmed — Dragon Roll Cafe')

@section('content')

<div class="max-w-lg mx-auto text-center bg-white rounded-2xl shadow p-10">

    <div class="text-6xl mb-4">🎉</div>
    <h1 class="text-2xl font-bold text-amber-900 mb-2">Thank You for Reserving Your Game Session!</h1>
    <p class="text-amber-700 italic mb-8">"Your adventure awaits — may your dice roll true!"</p>

    {{-- Booking details --}}
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 text-left mb-8">
        <h2 class="text-lg font-semibold text-amber-800 mb-4">Booking Details</h2>

        <div class="space-y-2 text-sm text-stone-700">
            <div class="flex justify-between">
                <span class="font-medium">Member Email:</span>
                <span>{{ App\Models\Member::find(session('member_id'))->email ?? '' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Date:</span>
                <span>{{ session('booking_date') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Time Slot:</span>
                <span>{{ session('booking_time_slot') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Space:</span>
                <span>{{ session('booking_space') }}</span>
            </div>
        </div>
    </div>

    <a href="/"
       class="inline-block bg-amber-700 text-white px-10 py-3 rounded-xl font-semibold hover:bg-amber-800 transition">
        OK
    </a>

</div>

@endsection
