<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Services\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    public function __construct(protected TenantManager $tenants) {}

    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('tenant');

        $tenant = Tenant::query()
            ->where('schema_name', $slug)
            ->first();

        if (! $tenant) {
            abort(404, 'Tenant not found.');
        }

        if (! $tenant->status) {
            abort(403, 'This tenant account is inactive.');
        }

        $this->tenants->setTenant($tenant);

        $request->attributes->set('tenant', $tenant);
        view()->share('currentTenant', $tenant);

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $this->tenants->useCentral();
    }
}
