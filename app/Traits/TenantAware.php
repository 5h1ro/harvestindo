<?php

namespace App\Traits;

use App\Models\Scopes\TenantScope;
use App\Services\TenantService;

trait TenantAware
{
    protected static function bootTenantAware()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            if (!$model->tenant_id) {
                $tenantId = app(TenantService::class)->getTenantId();
                if ($tenantId) {
                    $model->tenant_id = $tenantId;
                }
            }
        });
    }
}