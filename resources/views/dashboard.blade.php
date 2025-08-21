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

    {{-- Dashboard Content --}}
    <main class="container mx-auto px-6 py-10 relative z-10">

        <!-- Dashboard Title -->
        <h2 class="text-3xl font-bold mb-8 text-gray-800">📊 Dashboard Overview</h2>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
                <h3 class="text-lg font-semibold text-gray-600">Total Residents</h3>
                <p class="text-3xl font-bold text-gray-900 mt-2">1,254</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
                <h3 class="text-lg font-semibold text-gray-600">Waste Reports</h3>
                <p class="text-3xl font-bold text-gray-900 mt-2">89</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-500">
                <h3 class="text-lg font-semibold text-gray-600">Pending Pickups</h3>
                <p class="text-3xl font-bold text-gray-900 mt-2">14</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-red-500">
                <h3 class="text-lg font-semibold text-gray-600">Complaints</h3>
                <p class="text-3xl font-bold text-gray-900 mt-2">7</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Waste Collection Trends</h3>
                <canvas id="wasteChart"></canvas>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Resident Participation</h3>
                <canvas id="residentsChart"></canvas>
            </div>
        </div>

        <!-- Recent Reports -->
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h3 class="text-lg font-bold text-gray-700 mb-4">Recent Waste Reports</h3>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-left text-gray-600 text-sm">
                            <th class="p-3">ID</th>
                            <th class="p-3">Resident</th>
                            <th class="p-3">Type</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Date</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <tr class="border-b">
                            <td class="p-3">#101</td>
                            <td class="p-3">Juan Dela Cruz</td>
                            <td class="p-3">Plastic</td>
                            <td class="p-3"><span class="bg-green-100 text-green-600 px-2 py-1 rounded-lg text-xs">Collected</span></td>
                            <td class="p-3">Aug 20, 2025</td>
                        </tr>
                        <tr class="border-b">
                            <td class="p-3">#102</td>
                            <td class="p-3">Maria Santos</td>
                            <td class="p-3">Biodegradable</td>
                            <td class="p-3"><span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-lg text-xs">Pending</span></td>
                            <td class="p-3">Aug 21, 2025</td>
                        </tr>
                        <tr>
                            <td class="p-3">#103</td>
                            <td class="p-3">Pedro Ramirez</td>
                            <td class="p-3">Metal</td>
                            <td class="p-3"><span class="bg-red-100 text-red-600 px-2 py-1 rounded-lg text-xs">Delayed</span></td>
                            <td class="p-3">Aug 21, 2025</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    {{-- Footer --}}
    @include('partials.footer')

@endsection
