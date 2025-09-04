<form action="{{ isset($task) ? route('task.update',$task->id ) : route('tasks.store') }}" method="POST" class="space-y-4">
    @csrf

    @if(isset($task))
        @method('PUT')
    @endif

    {{-- Title --}}
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">Task Title</label>
        <input type="text" name="title" id="title" value="{{ $task->title ?? old('title') }}"
            class="mt-1 block w-full px-3 py-2 border rounded focus:ring focus:ring-blue-200"
            required>
    </div>

    {{-- Description --}}
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" id="description" rows="4"
            class="mt-1 block w-full px-3 py-2 border rounded focus:ring focus:ring-blue-200">{{ $task->description ?? old('description') }}</textarea>
    </div>

    {{-- Long Description --}}
    <div>
        <label for="long_description" class="block text-sm font-medium text-gray-700">Long Description</label>
        <textarea name="long_description" id="long_description" rows="4"
            class="mt-1 block w-full px-3 py-2 border rounded focus:ring focus:ring-blue-200">{{ $task->long_description ?? old('long_description') }}</textarea>
    </div>

    {{-- Completed (optional toggle) --}}
    <div class="flex items-center">
        <input type="checkbox" name="completed" id="completed" value="1"
            class="h-4 w-4 text-blue-600 border-gray-300 rounded"
            {{ old('completed', $task->completed ?? false) ? 'checked' : '' }}>
        <label for="completed" class="ml-2 text-sm text-gray-700">Mark as Completed</label>
    </div>

    {{-- Submit --}}
    <div>
        <button type="submit"
            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded">
            Update Task
        </button>
    </div>
</form>