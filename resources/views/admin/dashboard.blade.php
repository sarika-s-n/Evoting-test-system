@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">
    <h1 class="text-4xl font-extrabold mb-8 text-center text-gray-800"> Dashboard</h1>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-red-500 via-yellow-500 to-green-500 text-white p-6 rounded-2xl shadow-xl transform hover:scale-105 transition-transform">
            <h2 class="text-xl font-semibold">Total Voters</h2>
            <p class="text-3xl mt-3 font-bold">{{ $totalVoters }}</p>
        </div>

        <div class="bg-gradient-to-r from-purple-500 via-pink-500 to-red-400 text-white p-6 rounded-2xl shadow-xl transform hover:scale-105 transition-transform">
            <h2 class="text-xl font-semibold">Total Votes</h2>
            <p class="text-3xl mt-3 font-bold">{{ $totalVotes }}</p>
        </div>

        <div class="bg-gradient-to-r from-blue-500 via-teal-400 to-green-300 text-white p-6 rounded-2xl shadow-xl transform hover:scale-105 transition-transform">
            <h2 class="text-xl font-semibold">Total Candidates</h2>
            <p class="text-3xl mt-3 font-bold">{{ $candidates->count() }}</p>
        </div>
    </div>

    <!-- View Results button -->
    <div class="mt-10 text-center">
        <a href="{{ route('admin.results') }}" class="inline-block bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-semibold px-8 py-3 rounded-xl shadow-xl transition-all">
            View Results
        </a>
    </div>
</div>
@endsection