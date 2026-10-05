@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block text-sm font-medium text-zinc-800">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $course->name ?? '') }}" class="mt-2 w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/20">
        @error('name')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="difficulty" class="block text-sm font-medium text-zinc-800">Difficulty</label>
        <select id="difficulty" name="difficulty" class="mt-2 w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/20">
            <option value="">Select difficulty</option>
            @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty ?? '') === $difficulty)>{{ $difficulty }}</option>
            @endforeach
        </select>
        @error('difficulty')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="duration" class="block text-sm font-medium text-zinc-800">Duration in Weeks</label>
        <input id="duration" name="duration" type="number" min="1" value="{{ old('duration', $course->duration ?? '') }}" class="mt-2 w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/20">
        @error('duration')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="fee" class="block text-sm font-medium text-zinc-800">Fee</label>
        <input id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee', $course->fee ?? '') }}" class="mt-2 w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/20">
        @error('fee')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium text-zinc-800">Description</label>
        <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/20">{{ old('description', $course->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-3 text-sm font-medium text-zinc-800">
        <input name="is_active" type="hidden" value="0">
        <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $course->is_active ?? true)) class="size-4 rounded border-zinc-300 text-teal-700 focus:ring-teal-700">
        Active course
    </label>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button type="submit" class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">{{ $buttonText }}</button>
    <a href="{{ route('courses.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-800 hover:bg-zinc-100">Cancel</a>
</div>
