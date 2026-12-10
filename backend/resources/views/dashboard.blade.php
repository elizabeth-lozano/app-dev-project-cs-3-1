@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1 class="text-2xl font-bold mb-6">Welcome, {{ auth()->user()->name }}</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4"><div class="text-sm text-gray-500">Total tasks</div><div class="text-2xl font-bold">{{ $total }}</div></div>
    <div class="bg-white rounded-lg shadow p-4"><div class="text-sm text-gray-500">Completed</div><div class="text-2xl font-bold text-green-600">{{ $completed }}</div></div>
    <div class="bg-white rounded-lg shadow p-4"><div class="text-sm text-gray-500">Pending</div><div class="text-2xl font-bold text-blue-600">{{ $pending }}</div></div>
    <div class="bg-white rounded-lg shadow p-4"><div class="text-sm text-gray-500">Overdue</div><div class="text-2xl font-bold text-red-600">{{ $overdue->count() }}</div></div>
</div>

<div class="bg-white rounded-lg shadow p-4 mb-6">
    <div class="flex justify-between text-sm mb-1"><span>Overall progress</span><span>{{ $progress }}%</span></div>
    <div class="w-full bg-gray-200 rounded-full h-3">
        <div class="bg-green-500 h-3 rounded-full" style="width: {{ $progress }}%"></div>
    </div>
</div>

@if ($overdue->isNotEmpty())
    <h2 class="text-lg font-semibold mb-2 text-red-600">Overdue</h2>
    @foreach ($overdue as $task)
        <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-2 flex justify-between">
            <div>
                <div class="font-medium">{{ $task->title }}</div>
                <div class="text-sm text-gray-600">{{ $task->subject->name }} · was due {{ $task->due_at->diffForHumans() }}</div>
            </div>
            <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                @csrf @method('PATCH')
                <button class="text-sm text-green-700 hover:underline">Mark done</button>
            </form>
        </div>
    @endforeach
@endif

<h2 class="text-lg font-semibold mt-6 mb-2">Upcoming deadlines</h2>
@forelse ($upcoming as $task)
    <div class="bg-white rounded-lg shadow p-3 mb-2 flex justify-between">
        <div>
            <div class="font-medium">{{ $task->title }}</div>
            <div class="text-sm text-gray-500 flex items-center gap-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full" style="background: {{ $task->subject->color }}"></span>
                {{ $task->subject->name }} · <span class="capitalize">{{ $task->type }}</span>
                · {{ $task->due_at->format('M d, g:i A') }} ({{ $task->due_at->diffForHumans() }})
            </div>
        </div>
        <form method="POST" action="{{ route('tasks.toggle', $task) }}">
            @csrf @method('PATCH')
            <button class="text-sm text-green-700 hover:underline">Mark done</button>
        </form>
    </div>
@empty
    <p class="text-gray-500">No upcoming deadlines. <a href="{{ route('tasks.create') }}" class="text-blue-600 hover:underline">Add a task</a></p>
@endforelse
@endsection

@push('scripts')
<script>
    const dueSoon = @json($dueSoon->map(fn ($t) => ['title' => $t->title, 'due' => $t->due_at->format('M d, g:i A')]));

    const bar = document.createElement('div');
    bar.className = 'fixed bottom-4 right-4 bg-white border rounded-lg shadow p-3 text-sm max-w-xs';
    if ('Notification' in window && dueSoon.length > 0) {
        if (Notification.permission === 'granted') {
            notifyDueSoon();
        } else if (Notification.permission === 'default') {
            bar.innerHTML = 'Get reminders for tasks due within 24 hours? <button id="enable-notif" class="ml-2 text-blue-600 underline">Enable</button>';
            document.body.appendChild(bar);
            document.getElementById('enable-notif').onclick = async () => {
                if (await Notification.requestPermission() === 'granted') notifyDueSoon();
                bar.remove();
            };
        }
    }

    function notifyDueSoon() {
        navigator.serviceWorker.ready.then((reg) => {
            dueSoon.forEach((t) =>
                reg.showNotification('Deadline soon: ' + t.title, {
                    body: 'Due ' + t.due,
                    icon: '/icons/icon-192.png',
                })
            );
        });
    }
</script>
@endpush