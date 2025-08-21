@extends('layouts.app')

@section('content')

    <!-- Floating Background Elements -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute top-20 left-10 w-32 h-32 bg-gradient-to-br from-blue-200 to-purple-200 rounded-full opacity-20"></div>
        <div class="absolute top-40 right-20 w-24 h-24 bg-gradient-to-br from-green-200 to-blue-200 rounded-full opacity-20"></div>
        <div class="absolute bottom-40 left-20 w-40 h-40 bg-gradient-to-br from-purple-200 to-pink-200 rounded-full opacity-20"></div>
        <div class="absolute bottom-20 right-10 w-28 h-28 bg-gradient-to-br from-yellow-200 to-orange-200 rounded-full opacity-20"></div>
    </div>

    {{-- Header --}}
    @include('partials.header')

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Schedule Content --}}
    <main class="container mx-auto px-6 py-10 relative z-10">
        <!-- Title -->
        <h2 class="text-3xl font-bold mb-8 text-gray-800">🗓 Waste Collection Schedule</h2>

        <!-- Schedule Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Monday -->
            <div class="p-6 bg-white rounded-xl shadow-md border-l-4 border-blue-500">
                <h3 class="text-lg font-semibold text-gray-800">Monday</h3>
                <p class="text-sm text-gray-600">Plastic & Bottles</p>
                <p class="text-xs text-gray-500">8:00 AM - 12:00 NN</p>
            </div>

            <!-- Tuesday -->
            <div class="p-6 bg-white rounded-xl shadow-md border-l-4 border-green-500">
                <h3 class="text-lg font-semibold text-gray-800">Tuesday</h3>
                <p class="text-sm text-gray-600">Biodegradable Waste</p>
                <p class="text-xs text-gray-500">8:00 AM - 12:00 NN</p>
            </div>

            <!-- Wednesday -->
            <div class="p-6 bg-white rounded-xl shadow-md border-l-4 border-yellow-500">
                <h3 class="text-lg font-semibold text-gray-800">Wednesday</h3>
                <p class="text-sm text-gray-600">Paper & Cartons</p>
                <p class="text-xs text-gray-500">8:00 AM - 12:00 NN</p>
            </div>

            <!-- Thursday -->
            <div class="p-6 bg-white rounded-xl shadow-md border-l-4 border-purple-500">
                <h3 class="text-lg font-semibold text-gray-800">Thursday</h3>
                <p class="text-sm text-gray-600">Glass & Metal</p>
                <p class="text-xs text-gray-500">8:00 AM - 12:00 NN</p>
            </div>

            <!-- Friday -->
            <div class="p-6 bg-white rounded-xl shadow-md border-l-4 border-red-500">
                <h3 class="text-lg font-semibold text-gray-800">Friday</h3>
                <p class="text-sm text-gray-600">General Waste</p>
                <p class="text-xs text-gray-500">8:00 AM - 12:00 NN</p>
            </div>

            <!-- Saturday -->
            <div class="p-6 bg-white rounded-xl shadow-md border-l-4 border-indigo-500">
                <h3 class="text-lg font-semibold text-gray-800">Saturday</h3>
                <p class="text-sm text-gray-600">Special Pickup Requests</p>
                <p class="text-xs text-gray-500">8:00 AM - 12:00 NN</p>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    @include('partials.footer')

@endsection
