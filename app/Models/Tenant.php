<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    /**
     * Always resolve from the central schema, even when tenant search_path is active.
     */
    protected $table = 'public.tenants';

    protected $fillable = [
        'name',
        'schema_name',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function isActive(): bool
    {
        return (bool) $this->status;
    }

    public function activate(): void
    {
        $this->update(['status' => true]);
    }

    public function deactivate(): void
    {
        $this->update(['status' => false]);
    }
}
