<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class TenantManager
{
    protected const RESERVED_SCHEMAS = [
        'public',
        'information_schema',
        'pg_catalog',
        'pg_toast',
        'pg_temp',
        'pg_toast_temp',
    ];

    public function current(): ?Tenant
    {
        return app()->bound('currentTenant') ? app('currentTenant') : null;
    }

    public function setTenant(?Tenant $tenant): void
    {
        if ($tenant === null) {
            $this->useCentral();

            return;
        }

        $this->validateSchemaName($tenant->schema_name);
        $this->setSearchPath($tenant->schema_name);
        app()->instance('currentTenant', $tenant);
    }

    public function useCentral(): void
    {
        $this->setSearchPath('public');

        if (app()->bound('currentTenant')) {
            app()->forgetInstance('currentTenant');
        }
    }

    /**
     * @param  bool  $reconnect  Reconnect when spawning Artisan/migrate so config search_path is applied fresh.
     */
    public function setSearchPath(string $schema, bool $reconnect = false): void
    {
        $this->validateSchemaName($schema);

        config(['database.connections.pgsql.search_path' => $schema]);

        if ($reconnect) {
            DB::purge('pgsql');
            DB::reconnect('pgsql');
        }

        DB::connection('pgsql')->statement('SET search_path TO "'.$schema.'"');
    }

    public function createTenant(array $data): Tenant
    {
        $schema = Str::lower($data['schema_name']);
        $this->validateSchemaName($schema);

        if (in_array($schema, self::RESERVED_SCHEMAS, true)) {
            throw new InvalidArgumentException("Schema name [{$schema}] is reserved.");
        }

        $this->useCentral();

        $tenant = Tenant::create([
            'name' => $data['name'],
            'schema_name' => $schema,
            'status' => $data['status'] ?? true,
        ]);

        try {
            $this->provisionSchema($tenant, $data);
        } catch (\Throwable $e) {
            $this->useCentral();
            $this->dropSchema($schema);
            $tenant->delete();

            throw $e;
        }

        $this->useCentral();

        return $tenant->fresh();
    }

    public function provisionSchema(Tenant $tenant, array $data = []): void
    {
        $schema = $tenant->schema_name;

        DB::connection('pgsql')->statement('CREATE SCHEMA IF NOT EXISTS "'.$schema.'"');

        // Keep the same PDO connection so CREATE SCHEMA remains visible inside DB transactions.
        $this->setSearchPath($schema);

        Artisan::call('migrate', [
            '--database' => 'pgsql',
            '--path' => 'database/migrations/tenant',
            '--force' => true,
        ]);

        // Migrator may leave search_path stale after internal reconnects.
        $this->setSearchPath($schema);

        User::query()->create([
            'name' => $data['admin_name'] ?? 'Tenant Admin',
            'email' => $data['admin_email'] ?? $schema.'@example.com',
            'password' => $data['admin_password'] ?? 'password',
            'email_verified_at' => now(),
        ]);
    }

    public function dropSchema(string $schema): void
    {
        $this->validateSchemaName($schema);

        DB::connection('pgsql')->statement('DROP SCHEMA IF EXISTS "'.$schema.'" CASCADE');
    }

    public function validateSchemaName(string $schema): void
    {
        if (! preg_match('/^[a-z][a-z0-9_]{1,30}$/', $schema)) {
            throw new InvalidArgumentException(
                'Schema name must start with a letter and contain only lowercase letters, numbers, and underscores (2–31 chars).'
            );
        }
    }
}
