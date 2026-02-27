@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 p-6 bg-white shadow-md rounded-lg">
    <h2 class="text-2xl font-bold mb-6 text-center">Cast Your Vote</h2>

    <form action="{{ route('vote.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            @foreach($candidates as $candidate)
            <label class="flex items-center p-4 border rounded-lg hover:bg-gray-50 cursor-pointer">
                <input type="radio" name="candidate_id" value="{{ $candidate->id }}" class="form-radio h-5 w-5 text-blue-600">
                <span class="ml-4 text-lg">{{ $candidate->name }} <span class="text-gray-500">({{ $candidate->party }})</span></span>
            </label>
            @endforeach
        </div>

        <div class="mt-6 text-center">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition-colors">
                Submit Vote
            </button>
        </div>
    </form>
</div>

<!-- Toast notifications -->
<div id="toast-container" class="fixed top-5 right-5 space-y-2 z-50"></div>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        @if(session('success'))
            let toast = document.createElement('div');
            toast.className = 'bg-green-500 text-white px-4 py-3 rounded shadow-lg';
            toast.innerText = "{{ session('success') }}";
            document.getElementById('toast-container').appendChild(toast);
            setTimeout(() => toast.remove(), 4000);
        @endif

        @if(session('error'))
            let toast = document.createElement('div');
            toast.className = 'bg-red-500 text-white px-4 py-3 rounded shadow-lg';
            toast.innerText = "{{ session('error') }}";
            document.getElementById('toast-container').appendChild(toast);
            setTimeout(() => toast.remove(), 4000);
        @endif
    });
</script>
@endsection