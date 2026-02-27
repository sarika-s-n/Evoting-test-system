<?php
namespace App\Http\Controllers;
use app\http\middleware\RoleMiddleware;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;
use App\Models\Candidate;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalVoters = User::where('role', 'voter')->count();
        $totalVotes = Vote::count();
        $candidates = Candidate::all();

        return view('admin.dashboard', compact('totalVoters', 'totalVotes', 'candidates'));
    }

    public function results()
    {
        $candidates = Candidate::withCount('votes')->get(); 
        return view('admin.results', compact('candidates'));
    }
}