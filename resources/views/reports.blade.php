@extends('layouts.app')

@section('content')
    @include('partials.header')
    @include('partials.navbar')

    <main class="container mx-auto px-6 py-10">
        <h2 class="text-2xl font-bold mb-6">📝 Waste Reports</h2>
        <p class="text-gray-600">List and manage all resident-submitted waste reports.</p>
    </main>

    @include('partials.footer')
@endsection
