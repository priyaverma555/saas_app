<x-tenant-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tasks</h2>
            <a href="{{ route('tenant.tasks.create', $currentTenant->schema_name) }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                Create task
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                <tr>
                    <th class="px-5 py-3 text-left">Title</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-left">Updated</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr class="border-t border-gray-100">
                        <td class="px-5 py-3 font-medium">{{ $task->title }}</td>
                        <td class="px-5 py-3">{{ \App\Models\Task::STATUSES[$task->status] ?? $task->status }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $task->updated_at->format('M d, Y H:i') }}</td>
                        <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('tenant.tasks.show', [$currentTenant->schema_name, $task]) }}" class="text-indigo-600 hover:underline">View</a>
                            <a href="{{ route('tenant.tasks.edit', [$currentTenant->schema_name, $task]) }}" class="text-slate-600 hover:underline">Edit</a>
                            <form action="{{ route('tenant.tasks.destroy', [$currentTenant->schema_name, $task]) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this task?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-gray-500">No tasks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $tasks->links() }}
    </div>
</x-tenant-layout>
