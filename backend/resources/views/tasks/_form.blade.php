<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium mb-1">Subject</label>
        <select name="subject_id" required class="w-full border rounded px-3 py-2">
            <option value="">Select a subject</option>
            @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}"
                    @selected(old('subject_id', $task->subject_id ?? '') == $subject->id)>
                    {{ $subject->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Title</label>
        <input type="text" name="title" value="{{ old('title', $task->title ?? '') }}" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Type</label>
        <select name="type" required class="w-full border rounded px-3 py-2">
            @foreach (['assignment' => 'Assignment', 'exam' => 'Exam', 'activity' => 'School activity'] as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $task->type ?? 'assignment') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Deadline</label>
        <input type="datetime-local" name="due_at"
               value="{{ old('due_at', isset($task) ? $task->due_at->format('Y-m-d\TH:i') : '') }}"
               required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Description (optional)</label>
        <textarea name="description" rows="3" class="w-full border rounded px-3 py-2">{{ old('description', $task->description ?? '') }}</textarea>
    </div>
    <div>
        <button class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">Save</button>
        <a href="{{ route('tasks.index') }}" class="ml-2 text-gray-600 hover:underline">Cancel</a>
    </div>
</div>