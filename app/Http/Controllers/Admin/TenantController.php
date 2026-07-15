<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\TenantManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function __construct(protected TenantManager $tenants) {}

    public function index(): View
    {
        return view('admin.tenants.index', [
            'tenants' => Tenant::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.tenants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'schema_name' => [
                'required',
                'string',
                'max:31',
                'regex:/^[a-z][a-z0-9_]{1,30}$/',
                Rule::unique('tenants', 'schema_name'),
                Rule::notIn(['public', 'information_schema', 'pg_catalog', 'pg_toast']),
            ],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255'],
            'admin_password' => ['required', 'string', 'min:8'],
            'status' => ['sometimes', 'boolean'],
        ], [
            'schema_name.regex' => 'Schema must start with a letter and use only lowercase letters, numbers, and underscores.',
        ]);

        $data['status'] = $request->boolean('status', true);

        $tenant = $this->tenants->createTenant($data);

        return redirect()
            ->route('admin.tenants.show', $tenant)
            ->with('success', "Tenant [{$tenant->name}] created with schema [{$tenant->schema_name}].");
    }

    public function show(Tenant $tenant): View
    {
        return view('admin.tenants.show', compact('tenant'));
    }

    public function toggleStatus(Tenant $tenant): RedirectResponse
    {
        if ($tenant->isActive()) {
            $tenant->deactivate();
            $message = "Tenant [{$tenant->name}] has been deactivated.";
        } else {
            $tenant->activate();
            $message = "Tenant [{$tenant->name}] has been activated.";
        }

        return back()->with('success', $message);
    }
}
