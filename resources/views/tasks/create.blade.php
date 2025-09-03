@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Create Task</h2>

        <div class="p-6 bg-white shadow rounded-lg">
            <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4 text-white">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    @error('title') 
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Due Date</label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Priority</label>
                    <select name="priority"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Select priority</option>
                        <option value="low" {{ old('priority')=='low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority')=='medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority')=='high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">
                        Save Task
                    </button>
                    <a href="{{ route('tasks.index') }}" class="ml-2 text-gray-600 hover:underline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
