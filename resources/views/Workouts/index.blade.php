@extends('layouts.app')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-medium text-gray-700">All Workouts</h2>
    <a href="{{ route('workouts.create') }}"
       class="bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
        + Log Workout
    </a>
</div>

@if($workouts->isEmpty())
<div class="text-center py-16 text-gray-400">
    <p class="text-sm">No workouts yet. Log one to get started.</p>
</div>
@else
<div class="bg-white rounded-xl border border-gray-200 divide-y divide-gray-100">
    @foreach($workouts as $workout)
    <div class="flex items-center justify-between px-5 py-4">

        <div class="flex-1 min-w-0 mr-4">
            <p class="text-sm font-medium text-gray-900 truncate">{{ $workout->title }}</p>
            <div class="flex items-center gap-2 mt-0.5">
                @php
                    $typeStyle = match($workout->workout_type) {
                        'strength'    => 'bg-purple-50 text-purple-700',
                        'cardio'      => 'bg-blue-50 text-blue-700',
                        'flexibility' => 'bg-teal-50 text-teal-700',
                        'hiit'        => 'bg-orange-50 text-orange-700',
                        'sports'      => 'bg-indigo-50 text-indigo-700',
                        default       => 'bg-gray-100 text-gray-500',
                    };
                    $typeLabel = match($workout->workout_type) {
                        'strength'    => '🏋️ Strength',
                        'cardio'      => '🏃 Cardio',
                        'flexibility' => '🧘 Flexibility',
                        'hiit'        => '⚡ HIIT',
                        'sports'      => '⚽ Sports',
                        default       => '🏅 Other',
                    };
                @endphp
                <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $typeStyle }}">{{ $typeLabel }}</span>
                @if($workout->duration_minutes)
                <span class="text-xs text-gray-400">{{ $workout->duration_minutes }} min</span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3">
            @php
                $statusStyle = match($workout->status) {
                    'completed'   => 'bg-green-50 text-green-700',
                    'in_progress' => 'bg-yellow-50 text-yellow-700',
                    default       => 'bg-gray-100 text-gray-500',
                };
                $statusLabel = match($workout->status) {
                    'completed'   => 'Completed',
                    'in_progress' => 'In Progress',
                    default       => 'Planned',
                };
            @endphp
            <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $statusStyle }}">
                {{ $statusLabel }}
            </span>

            <div class="flex items-center justify-center gap-3">
                <a href="{{ route('workouts.edit', $workout) }}"
                   class="text-xs text-blue-600 hover:underline">Edit</a>

                <form method="POST" action="{{ route('workouts.destroy', $workout) }}"
                      onsubmit="return confirm('Delete this workout?')" class="flex items-center justify-center">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-red-500 hover:underline">Delete</button>
                </form>
            </div>
        </div>

    </div>
    @endforeach
</div>

{{ $workouts->links() }}
@endif

@endsection