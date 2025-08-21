<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Tambacan - Waste Management System</title>

    {{-- Laravel Vite (loads Tailwind & JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- External Libraries --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gradient-to-br from-green-50 via-blue-50 to-purple-50 min-h-screen relative overflow-x-hidden">

    {{-- Main Page Content --}}
    @yield('content')

</body>
</html>
