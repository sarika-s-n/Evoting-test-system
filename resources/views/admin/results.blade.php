@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 p-6 bg-white shadow-md rounded-lg">
    <h2 class="text-2xl font-bold mb-6 text-center">Election Results</h2>

    <table class="w-full table-auto border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-4 py-2">Candidate</th>
                <th class="border px-4 py-2">Party</th>
                <th class="border px-4 py-2">Votes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($candidates as $candidate)
                <tr>
                    <td class="border px-4 py-2">{{ $candidate->name }}</td>
                    <td class="border px-4 py-2">{{ $candidate->party }}</td>
                    <td class="border px-4 py-2">{{ $candidate->votes_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection