@php $editing = isset($workout) && $workout->exists; @endphp

<div class="space-y-4">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Workout Title</label>
        <input type="text" name="title" value="{{ old('title', $workout->title ?? '') }}"
               placeholder="e.g. Morning Run, Leg Day, Yoga Session"
               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               required>
        @error('title')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
            <select name="workout_type"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @php $wt = old('workout_type', $workout->workout_type ?? 'strength'); @endphp
                <option value="strength"    {{ $wt === 'strength'    ? 'selected' : '' }}>🏋️ Strength</option>
                <option value="cardio"      {{ $wt === 'cardio'      ? 'selected' : '' }}>🏃 Cardio</option>
                <option value="flexibility" {{ $wt === 'flexibility' ? 'selected' : '' }}>🧘 Flexibility</option>
                <option value="hiit"        {{ $wt === 'hiit'        ? 'selected' : '' }}>⚡ HIIT</option>
                <option value="sports"      {{ $wt === 'sports'      ? 'selected' : '' }}>⚽ Sports</option>
                <option value="other"       {{ $wt === 'other'       ? 'selected' : '' }}>🏅 Other</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Duration <span class="text-gray-400 font-normal">(minutes)</span></label>
            <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $workout->duration_minutes ?? '') }}"
                   placeholder="e.g. 45"
                   min="1" max="600"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('duration_minutes')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
        <select name="status"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @php $s = old('status', $workout->status ?? 'planned'); @endphp
            <option value="planned"     {{ $s === 'planned'     ? 'selected' : '' }}>Planned</option>
            <option value="in_progress" {{ $s === 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed"   {{ $s === 'completed'   ? 'selected' : '' }}>Completed</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Notes <span class="text-gray-400 font-normal">(optional)</span></label>
        <textarea name="notes" rows="3"
                  placeholder="Sets, reps, distance, how it went…"
                  class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none">{{ old('notes', $workout->notes ?? '') }}</textarea>
        @error('notes')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="bg-blue-600 text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-blue-700 transition-colors">
            {{ $editing ? 'Update Workout' : 'Log Workout' }}
        </button>
        <a href="{{ route('workouts.index') }}" class="text-sm text-gray-400 hover:text-gray-600">Cancel</a>
    </div>

</div>