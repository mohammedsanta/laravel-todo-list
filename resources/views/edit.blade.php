@extends('layouts.app')

@section('title','Edit Task')

@section('content')
<div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded shadow">

    {{-- Page title --}}
    <h1 class="text-3xl font-bold mb-6">Edit Task</h1>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Create form --}}

    @include('form')

    {{-- Back to list --}}
    <div class="mt-4">
        <a href="{{ route('tasks') }}" class="text-blue-600 hover:underline">← Back to Tasks</a>
    </div>
</div>
@endsection
