@extends('layouts.app')

@section('title','📝My To-Do List')
@section('content')

@if (session('status'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('status') }}
    </div>
@endif

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">📝 My To-Do List</h1>
        <a href="{{ route('task.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            + New Task
        </a>
    </div>

    <div class="space-y-4">
        @foreach($tasks as $task)
            <div class="bg-white shadow-md rounded p-4 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <input type="checkbox" class="h-5 w-5 text-blue-600 border-gray-300 rounded"
                        @if($task['completed']) checked @endif disabled>

                    <div>
                        <h2 class="text-lg font-medium {{ $task['completed'] ? 'line-through text-gray-400' : 'text-gray-800' }}">
                            <a href="{{ route('task.show', ['id' => $task->id] ) }}">{{ $task['title'] }}</a>
                        </h2>
                        <p class="text-sm text-gray-500">{{ $task['description'] }}</p>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <a href="{{ route('task.edit',$task->id) }}" class="text-blue-500 hover:underline text-sm">Edit</a>
                    <form action="{{ route('task.delete', $task->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500 hover:underline text-sm">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
