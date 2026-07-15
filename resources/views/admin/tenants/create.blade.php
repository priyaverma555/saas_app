<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create tenant</h2>
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 max-w-2xl">
        <p class="text-sm text-slate-500 mb-6">
            Creating a tenant provisions a dedicated PostgreSQL schema and runs tenant migrations for users and tasks.
        </p>

        <form method="POST" action="{{ route('admin.tenants.store') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="name" value="Tenant name" />
                <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name')" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="schema_name" value="Schema name (slug)" />
                <x-text-input id="schema_name" name="schema_name" class="block mt-1 w-full font-mono" :value="old('schema_name')" placeholder="acme_corp" required />
                <p class="mt-1 text-xs text-slate-500">Lowercase letters, numbers, underscores. Used in URLs as <code>/t/{schema}</code>.</p>
                <x-input-error :messages="$errors->get('schema_name')" class="mt-2" />
            </div>

            <div class="border-t border-slate-200 pt-5">
                <h3 class="font-medium mb-4">Initial tenant user</h3>

                <div class="space-y-4">
                    <div>
                        <x-input-label for="admin_name" value="Name" />
                        <x-text-input id="admin_name" name="admin_name" class="block mt-1 w-full" :value="old('admin_name', 'Tenant Admin')" required />
                        <x-input-error :messages="$errors->get('admin_name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="admin_email" value="Email" />
                        <x-text-input id="admin_email" name="admin_email" type="email" class="block mt-1 w-full" :value="old('admin_email')" required />
                        <x-input-error :messages="$errors->get('admin_email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="admin_password" value="Password" />
                        <x-text-input id="admin_password" name="admin_password" type="password" class="block mt-1 w-full" required />
                        <x-input-error :messages="$errors->get('admin_password')" class="mt-2" />
                    </div>
                </div>
            </div>

            <div>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="status" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('status', true))>
                    <span class="ms-2 text-sm text-gray-600">Active</span>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <x-primary-button>Create tenant</x-primary-button>
                <a href="{{ route('admin.tenants.index') }}" class="text-sm text-slate-600 underline">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
