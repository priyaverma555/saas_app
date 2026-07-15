<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tenants</h2>
            <a href="{{ route('admin.tenants.create') }}" class="inline-flex items-center px-4 py-2 bg-slate-800 text-white text-sm rounded-md hover:bg-slate-700">
                Create tenant
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-5 py-3 text-left">Name</th>
                    <th class="px-5 py-3 text-left">Schema</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-left">Created</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tenants as $tenant)
                    <tr class="border-t border-slate-100">
                        <td class="px-5 py-3 font-medium">{{ $tenant->name }}</td>
                        <td class="px-5 py-3 font-mono text-xs">{{ $tenant->schema_name }}</td>
                        <td class="px-5 py-3">
                            @if ($tenant->status)
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700">Active</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-rose-100 text-rose-700">Inactive</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-slate-500">{{ $tenant->created_at->format('M d, Y') }}</td>
                        <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.tenants.show', $tenant) }}" class="text-indigo-600 hover:underline">View</a>
                            <a href="{{ url('/t/'.$tenant->schema_name.'/login') }}" class="text-slate-600 hover:underline" target="_blank">Open app</a>
                            <form action="{{ route('admin.tenants.toggle-status', $tenant) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="{{ $tenant->status ? 'text-rose-600' : 'text-emerald-600' }} hover:underline">
                                    {{ $tenant->status ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-slate-500">No tenants found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $tenants->links() }}
    </div>
</x-admin-layout>
