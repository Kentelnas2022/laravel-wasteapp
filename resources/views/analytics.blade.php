@extends('layouts.app')

@section('content')

    <!-- Floating Background Elements -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute top-16 left-12 w-28 h-28 bg-gradient-to-br from-blue-300 to-purple-200 rounded-full opacity-20"></div>
        <div class="absolute top-36 right-24 w-32 h-32 bg-gradient-to-br from-green-200 to-blue-200 rounded-full opacity-20"></div>
        <div class="absolute bottom-36 left-24 w-44 h-44 bg-gradient-to-br from-pink-200 to-purple-200 rounded-full opacity-20"></div>
        <div class="absolute bottom-24 right-14 w-24 h-24 bg-gradient-to-br from-yellow-200 to-orange-200 rounded-full opacity-20"></div>
    </div>

    {{-- Header --}}
    @include('partials.header')

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Analytics Content --}}
    <main class="container mx-auto px-6 py-10 relative z-10">

        <!-- Page Title -->
        <div class="mb-10">
            <h2 class="text-4xl font-extrabold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                📊 Analytics & Insights
            </h2>
            <p class="text-gray-600 mt-2">Visual overview of reports, participation, and collection trends.</p>
        </div>

        <!-- Chart Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            <!-- Line Chart -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Waste Collection (Monthly)</h3>
                <canvas id="collectionChart"></canvas>
            </div>

            <!-- Bar Chart -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Zone Participation</h3>
                <canvas id="zoneChart"></canvas>
            </div>
        </div>

        <!-- Second Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Pie Chart -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Report Breakdown</h3>
                <canvas id="reportPie"></canvas>
            </div>

            <!-- Extra Card -->
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 p-6 rounded-2xl shadow-inner border border-blue-100">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Highlights</h3>
                <ul class="space-y-3 text-gray-700">
                    <li>✅ Collection increased <span class="font-bold text-green-600">+15%</span> this month</li>
                    <li>📉 Complaints dropped by <span class="font-bold text-blue-600">-8%</span></li>
                    <li>👥 Zone 2 has the <span class="font-bold text-purple-600">highest participation</span></li>
                </ul>
            </div>
        </div>

    </main>

    {{-- Footer --}}
    @include('partials.footer')

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Line Chart - Waste Collection
    new Chart(document.getElementById('collectionChart'), {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun'],
            datasets: [{
                label: 'Kg Collected',
                data: [300, 400, 350, 500, 450, 600],
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59,130,246,0.2)',
                fill: true,
                tension: 0.3
            }]
        }
    });

    // Bar Chart - Zone Participation
    new Chart(document.getElementById('zoneChart'), {
        type: 'bar',
        data: {
            labels: ['Zone 1','Zone 2','Zone 3','Zone 4'],
            datasets: [{
                label: 'Participants',
                data: [120, 180, 90, 140],
                backgroundColor: ['#3B82F6','#10B981','#F59E0B','#EF4444']
            }]
        }
    });

    // Pie Chart - Report Breakdown
    new Chart(document.getElementById('reportPie'), {
        type: 'pie',
        data: {
            labels: ['Plastic','Biodegradable','Metal','Other'],
            datasets: [{
                data: [40, 30, 20, 10],
                backgroundColor: ['#3B82F6','#10B981','#F59E0B','#6B7280']
            }]
        }
    });
</script>
@endpush
