<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkoutController extends Controller
{
    public function index(Request $req) {
        $q   = $req->q;
        $from = $req->from; // yyyy-mm-dd
        $to   = $req->to;   // yyyy-mm-dd

        $query = Workout::where('user_id', auth()->id());

        if ($q) {
            $query->where(function($x) use ($q) {
                $x->where('type','like',"%$q%")
                ->orWhere('notes','like',"%$q%");
            });
        }
        if ($from) $query->whereDate('workout_date','>=',$from);
        if ($to)   $query->whereDate('workout_date','<=',$to);

        $list = $query->orderByDesc('workout_date')->paginate(10)->withQueryString();

        // Rekap singkat
        $rekapQuery = Workout::where('user_id', auth()->id());
        if ($from) $rekapQuery->whereDate('workout_date','>=',$from);
        if ($to)   $rekapQuery->whereDate('workout_date','<=',$to);

        $totalMenit = (clone $rekapQuery)->sum('duration');
        $totalSesi  = (clone $rekapQuery)->count();

        return view('workouts.index', compact('list','q','from','to','totalMenit','totalSesi'));
    }

    public function create() { return view('workouts.create'); }

    public function store(Request $req)
    {
        $data = $req->validate([
            'workout_date' => ['required','date'],
            'type'         => ['required','string','max:100'],
            'duration'     => ['required','integer','min:1','max:1440'],
            'intensity'    => ['required','in:low,medium,high'],
            'notes'        => ['nullable','string','max:2000'],
        ]);
        $data['user_id'] = Auth::id();

        Workout::create($data);
        return redirect()->route('workouts.index')->with('success','Workout ditambahkan.');
    }

    public function edit(Workout $workout)
    {
        $this->authorizeOwner($workout);
        return view('workouts.edit', compact('workout'));
    }

    public function update(Request $req, Workout $workout)
    {
        $this->authorizeOwner($workout);
        $data = $req->validate([
            'workout_date' => ['required','date'],
            'type'         => ['required','string','max:100'],
            'duration'     => ['required','integer','min:1','max:1440'],
            'intensity'    => ['required','in:low,medium,high'],
            'notes'        => ['nullable','string','max:2000'],
        ]);

        $workout->update($data);
        return redirect()->route('workouts.index')->with('success','Workout diubah.');
    }

    public function destroy(Workout $workout)
    {
        $this->authorizeOwner($workout);
        $workout->delete();
        return redirect()->route('workouts.index')->with('success','Workout dihapus.');
    }

    private function authorizeOwner(Workout $workout)
    {
        abort_unless($workout->user_id === auth()->id(), 403);
    }
}
