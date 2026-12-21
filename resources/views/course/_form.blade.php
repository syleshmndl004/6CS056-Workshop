@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $course->name ?? '') }}" class="mt-2 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        @error('name')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="difficulty" class="block text-sm font-medium text-gray-700">Difficulty</label>
        <select id="difficulty" name="difficulty" class="mt-2 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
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
        <label for="duration" class="block text-sm font-medium text-gray-700">Duration in Weeks</label>
        <input id="duration" name="duration" type="number" min="1" value="{{ old('duration', $course->duration ?? '') }}" class="mt-2 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        @error('duration')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="fee" class="block text-sm font-medium text-gray-700">Fee</label>
        <input id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee', $course->fee ?? '') }}" class="mt-2 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        @error('fee')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('description', $course->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-3 text-sm font-medium text-gray-700">
        <input name="is_active" type="hidden" value="0">
        <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $course->is_active ?? true)) class="size-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
        Active course
    </label>
</div>

<div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
    <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">{{ $buttonText }}</button>
    <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-800 transition hover:bg-gray-100">Cancel</a>
</div>
