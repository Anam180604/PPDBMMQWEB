@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-r from-green-500 to-green-700 text-white min-h-screen flex flex-col justify-center items-center">
    <h1 class="text-5xl font-bold mb-4">PPDB Online Santri</h1>
    <p class="text-xl mb-6">Pendaftaran Pesantren Modern Tahun 2025</p>
    <div>
        @auth
            <a href="{{ route('redirect') }}" class="bg-white text-green-600 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="bg-white text-green-600 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100">Login</a>
            <a href="{{ route('register') }}" class="bg-green-800 text-white font-semibold px-6 py-3 rounded-lg shadow hover:bg-green-900 ml-3">Register</a>
        @endauth
    </div>
</div>
@endsection
