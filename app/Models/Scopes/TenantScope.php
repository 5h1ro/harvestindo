<?php

namespace App\Models\Scopes;

use App\Services\TenantService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $tenantId = app(TenantService::class)->getTenantId();

        if ($tenantId) {
            $column = sprintf('%s.tenant_id', $model->getTable());
            $builder->where(function ($query) use ($column, $tenantId) {
                $query->where($column, '=', $tenantId);
            });
        }
    }
}