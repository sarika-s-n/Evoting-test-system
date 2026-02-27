<?php

namespace App\Http\Controllers;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function index()
{
    $candidates = Candidate::all();
    return view('voter.vote', compact('candidates'));
}

public function store(Request $request)
{
    $user = auth()->user();

    // Prevent multiple votes
    if ($user->is_voted) {
        return back()->with('error', 'You have already voted.');
    }

    $request->validate([
        'candidate_id' => 'required|exists:candidates,id'
    ]);

    Vote::create([
        'user_id' => $user->id,
        'candidate_id' => $request->candidate_id,
    ]);

    // Mark user as voted
    $user->is_voted = 1;
    $user->save();

    return back()->with('success', 'Vote submitted successfully!');
}    

}
