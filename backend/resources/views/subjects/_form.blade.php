<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium mb-1">Subject name</label>
        <input type="text" name="name" value="{{ old('name', $subject->name ?? '') }}" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Color</label>
        <input type="color" name="color" value="{{ old('color', $subject->color ?? '#3b82f6') }}" class="h-10 w-20 border rounded">
    </div>
    <div>
        <button class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">Save</button>
        <a href="{{ route('subjects.index') }}" class="ml-2 text-gray-600 hover:underline">Cancel</a>
    </div>
</div>