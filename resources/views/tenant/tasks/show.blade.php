<x-tenant-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $task->title }}</h2>
            <a href="{{ route('tenant.tasks.index', $currentTenant->schema_name) }}" class="text-sm text-gray-600 underline">Back to tasks</a>
        </div>
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-2xl space-y-4">
        <div>
            <p class="text-sm text-gray-500">Status</p>
            <p class="mt-1 font-medium">{{ \App\Models\Task::STATUSES[$task->status] ?? $task->status }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Description</p>
            <p class="mt-1 whitespace-pre-wrap">{{ $task->description ?: '—' }}</p>
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Created</p>
                <p class="mt-1">{{ $task->created_at->format('M d, Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Updated</p>
                <p class="mt-1">{{ $task->updated_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
        <div class="pt-4 border-t border-gray-200 flex gap-3">
            <a href="{{ route('tenant.tasks.edit', [$currentTenant->schema_name, $task]) }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                Edit
            </a>
            <form action="{{ route('tenant.tasks.destroy', [$currentTenant->schema_name, $task]) }}" method="POST"
                  onsubmit="return confirm('Delete this task?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-rose-600 text-white text-sm rounded-md hover:bg-rose-500">
                    Delete
                </button>
            </form>
        </div>
    </div>
</x-tenant-layout>
