@extends('layouts.app')

@section('content')
    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <h2 class="text-xl font-semibold leading-tight text-gray-800 mb-4">
                Tasks List
            </h2>

            @if (session('success'))
                <div class="mb-4 p-4 text-green-700 bg-green-100 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('tasks.create') }}" class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    + Add Task
                </a>
            </div>
            <div class="text-white">
                <!-- <td class="px-4 py-3 capitalize text-white"> -->
                                    <form method="GET" action="{{ route('tasks.index') }}" class="mb-4 flex gap-4">
                                        <select name="priority" class="border rounded p-2">
                                            <option value="">All Priorities</option>
                                            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium
                                            </option>
                                            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High
                                            </option>
                                        </select>

                                        <select name="status" class="border rounded p-2">
                                            <option value="">All Status</option>
                                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                            </option>
                                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                                Completed</option>
                                        </select>

                                        <input type="date" name="due_date" value="{{ request('due_date') }}"
                                            class="border rounded p-2">

                                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Filter</button>
                                    </form>

                    
            </div>

            <div class="overflow-hidden bg-white shadow-md rounded-lg">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Priority</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Due Date</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $task->title }}</td>
                                <td class="px-4 py-3 capitalize">{{ $task->priority }}</td>
                                
                                <td class="px-4 py-3">
                                    <span
                                        class="px-2 py-1 text-xs rounded-full
                                                    {{ $task->status == 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $task->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $task->due_date ?? '-' }}</td>
                                <td class="px-4 py-3 flex gap-2">
                                    <a href="{{ route('tasks.edit', $task) }}"
                                        class="px-3 py-1 text-xs text-white bg-indigo-600 rounded hover:bg-indigo-700">Edit</a>

                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                        onsubmit="return confirm('Delete this task?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1 text-xs text-white bg-red-600 rounded hover:bg-red-700">
                                            Delete
                                        </button>
                                    </form>

                                    @if($task->status !== 'completed')
                                        <form action="{{ route('tasks.complete', $task) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 text-xs text-white bg-green-600 rounded hover:bg-green-700">
                                                Complete
                                            </button>
                                        </form>

                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                                    No tasks found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $tasks->links() }}

            </div>
        </div>
    </div>
@endsection