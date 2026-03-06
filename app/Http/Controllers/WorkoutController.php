<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WorkoutController extends Controller
{
    public function index(): View
    {
        $workouts = Workout::latest()->paginate(15);
        return view('workouts.index', compact('workouts'));
    }

    public function create(): View
    {
        return view('workouts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'notes'            => 'nullable|string|max:2000',
            'status'           => 'required|in:planned,in_progress,completed',
            'duration_minutes' => 'nullable|integer|min:1|max:600',
            'workout_type'     => 'required|in:strength,cardio,flexibility,hiit,sports,other',
        ]);

        Workout::create($validated);

        return redirect()->route('workouts.index')->with('success', 'Workout logged!');
    }

    public function show(Workout $workout): View
    {
        return view('workouts.show', compact('workout'));
    }

    public function edit(Workout $workout): View
    {
        return view('workouts.edit', compact('workout'));
    }

    public function update(Request $request, Workout $workout): RedirectResponse
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'notes'            => 'nullable|string|max:2000',
            'status'           => 'required|in:planned,in_progress,completed',
            'duration_minutes' => 'nullable|integer|min:1|max:600',
            'workout_type'     => 'required|in:strength,cardio,flexibility,hiit,sports,other',
        ]);

        $workout->update($validated);

        return redirect()->route('workouts.index')->with('success', 'Workout updated!');
    }

    public function destroy(Workout $workout): RedirectResponse
    {
        $workout->delete();

        return redirect()->route('workouts.index')->with('success', 'Workout deleted successfully!');
    }
}