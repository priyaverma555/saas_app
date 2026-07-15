<x-tenant-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">All tasks</p>
            <p class="mt-2 text-3xl font-semibold">{{ $taskCount }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Pending</p>
            <p class="mt-2 text-3xl font-semibold text-amber-600">{{ $pendingCount }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">In progress</p>
            <p class="mt-2 text-3xl font-semibold text-blue-600">{{ $inProgressCount }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Completed</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-600">{{ $completedCount }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-medium">Recent tasks</h3>
            <a href="{{ route('tenant.tasks.create', $currentTenant->schema_name) }}"
               class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                New task
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-3 text-left">Title</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentTasks as $task)
                        <tr class="border-t border-gray-100">
                            <td class="px-5 py-3">
                                <a href="{{ route('tenant.tasks.show', [$currentTenant->schema_name, $task]) }}" class="text-indigo-600 hover:underline">
                                    {{ $task->title }}
                                </a>
                            </td>
                            <td class="px-5 py-3">{{ \App\Models\Task::STATUSES[$task->status] ?? $task->status }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $task->updated_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-gray-500">No tasks yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-tenant-layout>
