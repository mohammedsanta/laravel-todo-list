@extends('layouts.app')

@section('title','Task: ' . $task->title)
@section('content')
<div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded shadow">

    {{-- Success message --}}
    @if(session('status'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('status') }}
        </div>
    @endif

    {{-- Task title --}}
    <h1 class="text-3xl font-bold mb-4">{{ $task->title }}</h1>

    {{-- Task description --}}
    <p class="mb-6 text-gray-700">{{ $task->description ?? 'No description provided.' }}</p>

    {{-- Current status --}}
    <p class="mb-6">
        Status: 
        @if($task->completed)
            <span class="text-green-600 font-semibold">Completed</span>
        @else
            <span class="text-red-600 font-semibold">Not Completed</span>
        @endif
    </p>

    {{-- Buttons to set complete / not complete --}}
    <div class="flex space-x-4">
        {{-- Mark as Complete --}}
        <form action="{{ route('tasks.toggle-complete', $task->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="completed" value="1" />
            <button type="submit"
                class="px-4 py-2 rounded
                {{ $task->completed ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700 text-white' }}"
                {{ $task->completed ? 'disabled' : '' }}>
                Mark as Complete
            </button>
        </form>

        {{-- Mark as Not Complete --}}
        <form action="{{ route('tasks.toggle-complete', $task->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="completed" value="0" />
            <button type="submit"
                class="px-4 py-2 rounded
                {{ !$task->completed ? 'bg-gray-400 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700 text-white' }}"
                {{ !$task->completed ? 'disabled' : '' }}>
                Mark as Not Complete
            </button>
        </form>
    </div>

    {{-- Edit button --}}
    <div class="mt-6">
        <a href="{{ route('task.edit', $task->id) }}"
            class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
            Edit Task
        </a>
    </div>

    {{-- Back to list --}}
    <div class="mt-4">
        <a href="{{ route('tasks') }}" class="text-blue-600 hover:underline">← Back to Tasks</a>
    </div>
</div>
@endsection
