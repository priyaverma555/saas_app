<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total tenants</p>
            <p class="mt-2 text-3xl font-semibold">{{ $tenantCount }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Active</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-600">{{ $activeCount }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Inactive</p>
            <p class="mt-2 text-3xl font-semibold text-rose-600">{{ $inactiveCount }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-slate-200">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="font-medium">Recent tenants</h3>
            <a href="{{ route('admin.tenants.create') }}" class="inline-flex items-center px-3 py-1.5 bg-slate-800 text-white text-sm rounded-md hover:bg-slate-700">
                Create tenant
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-3 text-left">Name</th>
                        <th class="px-5 py-3 text-left">Schema</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentTenants as $tenant)
                        <tr class="border-t border-slate-100">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.tenants.show', $tenant) }}" class="text-indigo-600 hover:underline">{{ $tenant->name }}</a>
                            </td>
                            <td class="px-5 py-3 font-mono text-xs">{{ $tenant->schema_name }}</td>
                            <td class="px-5 py-3">
                                @if ($tenant->status)
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700">Active</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-rose-100 text-rose-700">Inactive</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-slate-500">{{ $tenant->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-500">No tenants yet. Create your first one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
