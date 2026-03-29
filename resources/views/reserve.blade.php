@extends('layouts.app')

@section('title', 'Reserve a Space — Dragon Roll Cafe')

@section('content')

<div class="bg-white rounded-2xl shadow p-8">

    <h1 class="text-2xl font-bold text-amber-900 mb-1">Reserve Your Game Space</h1>
    <p class="text-stone-500 text-sm mb-6">Welcome back, {{ session('member_name') }}! Choose a date, time slot, and space.</p>

    {{-- Error messages --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 rounded-lg p-4 mb-6 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Step 1: Select date and time --}}
    <form method="GET" action="/reserve" class="mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">

            <div>
                <label class="block text-sm font-medium mb-1" for="date">Date</label>
                <input type="date" id="date" name="date"
                       value="{{ $date }}"
                       min="{{ date('Y-m-d') }}"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                       required />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1" for="time_slot">Time Slot</label>
                <select id="time_slot" name="time_slot"
                        class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                        required>
                    <option value="">-- Select a time slot --</option>
                    <option value="10:00-12:00" {{ $timeSlot === '10:00-12:00' ? 'selected' : '' }}>10:00 – 12:00</option>
                    <option value="14:00-16:00" {{ $timeSlot === '14:00-16:00' ? 'selected' : '' }}>14:00 – 16:00</option>
                    <option value="18:00-21:00" {{ $timeSlot === '18:00-21:00' ? 'selected' : '' }}>18:00 – 21:00</option>
                </select>
            </div>

        </div>

        <button type="submit"
                class="bg-amber-600 text-white px-6 py-2 rounded-xl font-semibold hover:bg-amber-700 transition text-sm">
            Show Available Spaces
        </button>
    </form>

    {{-- Step 2: Select a space and confirm --}}
    @if($date && $timeSlot)
        <form method="POST" action="/reserve">
            @csrf
            <input type="hidden" name="reservation_date" value="{{ $date }}" />
            <input type="hidden" name="time_slot" value="{{ $timeSlot }}" />

            <h2 class="text-lg font-semibold text-amber-800 mb-3">
                Available Spaces on {{ $date }} at {{ $timeSlot }}
            </h2>

            @if($availableSpaces->isEmpty())
                <p class="text-stone-500 text-sm mb-6">No spaces available for this date and time. Please try another slot.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    @foreach($availableSpaces as $space)
                        <label class="flex items-start gap-3 border border-stone-200 rounded-xl p-4 cursor-pointer hover:border-amber-400 transition has-[:checked]:border-amber-600 has-[:checked]:bg-amber-50">
                            <input type="radio" name="space_id" value="{{ $space->id }}" class="mt-1" required />
                            <div>
                                <p class="font-semibold text-stone-800">{{ $space->name }}</p>
                                <p class="text-xs text-amber-700 uppercase tracking-wide mb-1">{{ $space->type }}</p>
                                <p class="text-sm text-stone-500">Up to {{ $space->capacity }} players</p>
                                @if($space->description)
                                    <p class="text-xs text-stone-400 mt-1">{{ $space->description }}</p>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-amber-700 text-white px-8 py-2 rounded-xl font-semibold hover:bg-amber-800 transition">
                        Reserve
                    </button>
                    <button type="reset"
                            class="bg-stone-100 text-stone-700 px-6 py-2 rounded-xl font-semibold hover:bg-stone-200 transition">
                        Clear
                    </button>
                    <a href="/"
                       class="bg-white border border-stone-300 text-stone-600 px-6 py-2 rounded-xl font-semibold hover:bg-stone-50 transition">
                        Cancel
                    </a>
                </div>
            @endif
        </form>
    @endif

</div>

@endsection
