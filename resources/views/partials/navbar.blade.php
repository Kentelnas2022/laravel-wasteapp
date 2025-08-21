<!-- Navbar -->
<nav class="bg-white shadow-md relative z-10">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <div class="flex space-x-6">
            <a href="{{ route('dashboard') }}" class="text-gray-700 font-semibold hover:text-blue-600">📊 Dashboard</a>
            <a href="{{ route('schedule') }}" class="text-gray-700 font-semibold hover:text-blue-600">🗓️ Schedule</a>
            <a href="{{ route('reports') }}" class="text-gray-700 font-semibold hover:text-blue-600">📝 Reports</a>
            <a href="{{ route('sms') }}" class="text-gray-700 font-semibold hover:text-blue-600">📩 SMS Alerts</a>
            <a href="{{ route('education') }}" class="text-gray-700 font-semibold hover:text-blue-600">📚 Education</a>
            <a href="{{ route('analytics') }}" class="text-gray-700 font-semibold hover:text-blue-600">📈 Analytics</a>
        </div>
    </div>
</nav>
