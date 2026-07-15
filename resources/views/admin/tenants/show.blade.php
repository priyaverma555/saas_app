<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $tenant->name }}</h2>
            <a href="{{ route('admin.tenants.index') }}" class="text-sm text-slate-600 underline">Back to list</a>
        </div>
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 max-w-2xl space-y-4">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-500">Name</p>
                <p class="font-medium mt-1">{{ $tenant->name }}</p>
            </div>
            <div>
                <p class="text-slate-500">Schema</p>
                <p class="font-mono mt-1">{{ $tenant->schema_name }}</p>
            </div>
            <div>
                <p class="text-slate-500">Status</p>
                <p class="mt-1">
                    @if ($tenant->status)
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700">Active</span>
                    @else
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-rose-100 text-rose-700">Inactive</span>
                    @endif
                </p>
            </div>
            <div>
                <p class="text-slate-500">Created</p>
                <p class="mt-1">{{ $tenant->created_at->format('M d, Y H:i') }}</p>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 flex flex-wrap gap-3">
            <a href="{{ url('/t/'.$tenant->schema_name.'/login') }}" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                Open tenant app
            </a>

            <form action="{{ route('admin.tenants.toggle-status', $tenant) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 {{ $tenant->status ? 'bg-rose-600 hover:bg-rose-500' : 'bg-emerald-600 hover:bg-emerald-500' }} text-white text-sm rounded-md">
                    {{ $tenant->status ? 'Deactivate tenant' : 'Activate tenant' }}
                </button>
            </form>
        </div>

        <div class="pt-4 border-t border-slate-200 text-sm text-slate-500">
            <p>Tenant URL: <code class="text-slate-700">{{ url('/t/'.$tenant->schema_name) }}</code></p>
        </div>
    </div>
</x-admin-layout>
