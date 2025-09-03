@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

        <h2 class="text-xl font-semibold leading-tight text-gray-800 mb-4">
            Activity Logs
        </h2>

        <div class="overflow-hidden bg-white shadow-md rounded-lg">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">User</th>
                        <th class="px-4 py-3">Action</th>
                        <th class="px-4 py-3">Model</th>
                        <th class="px-4 py-3">Model ID</th>
                        <th class="px-4 py-3">Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $log->user->name ?? 'Deleted User' }}</td>
                            <td class="px-4 py-3">{{ $log->action }}</td>
                            <td class="px-4 py-3">{{ class_basename($log->model_type) }}</td>
                            <td class="px-4 py-3">{{ $log->model_id }}</td>
                            <td class="px-4 py-3">{{ $log->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                                No activity found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
