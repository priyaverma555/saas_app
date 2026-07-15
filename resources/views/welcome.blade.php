<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Multi-Tenant SaaS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-950 text-white min-h-screen">
    <div class="relative min-h-screen overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900"></div>
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-indigo-500/20 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative max-w-5xl mx-auto px-6 py-16 sm:py-24">
            <p class="text-sm uppercase tracking-[0.2em] text-indigo-300 mb-4">Laravel 12 · PostgreSQL schemas</p>
            <h1 class="text-4xl sm:text-5xl font-bold tracking-tight mb-4">{{ config('app.name', 'Multi-Tenant SaaS') }}
            </h1>
            <p class="text-lg text-slate-300 max-w-2xl mb-12">
                Single database, multiple schemas. Super admins manage tenants; each tenant gets an isolated app with
                auth, dashboard, and task CRUD.
            </p>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                    <h2 class="text-xl font-semibold mb-2">Super Admin</h2>
                    <p class="text-slate-300 text-sm mb-6">Create tenants, activate or deactivate accounts, and open
                        each tenant app.</p>
                    <a href="{{ route('admin.login') }}"
                        class="inline-flex items-center px-4 py-2 rounded-md bg-white text-slate-900 text-sm font-medium hover:bg-slate-100">
                        Admin login
                    </a>
                    <p class="mt-4 text-xs text-slate-400">Default: admin@example.com / password</p>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                    <h2 class="text-xl font-semibold mb-2">Tenant app</h2>
                    <p class="text-slate-300 text-sm mb-6">Enter a tenant schema slug to open that tenant’s isolated
                        application.</p>
                    <form action="#" method="get"
                        onsubmit="event.preventDefault(); const s=this.slug.value.trim(); if(s) window.location='/t/'+encodeURIComponent(s)+'/login';"
                        class="flex gap-2">
                        <input name="slug" type="text" placeholder="e.g. acme_corp" required
                            class="flex-1 rounded-md border-0 bg-white/10 text-white placeholder:text-slate-400 text-sm focus:ring-2 focus:ring-indigo-400">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 rounded-md bg-indigo-500 text-white text-sm font-medium hover:bg-indigo-400">
                            Open
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
