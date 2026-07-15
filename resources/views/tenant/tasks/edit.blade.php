<x-tenant-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit task</h2>
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-2xl">
        <form method="POST" action="{{ route('tenant.tasks.update', [$currentTenant->schema_name, $task]) }}" class="space-y-5">
            @csrf
            @method('PUT')
            @include('tenant.tasks._form')
            <div class="flex items-center gap-3">
                <x-primary-button>Update task</x-primary-button>
                <a href="{{ route('tenant.tasks.index', $currentTenant->schema_name) }}" class="text-sm text-gray-600 underline">Cancel</a>
            </div>
        </form>
    </div>
</x-tenant-layout>
