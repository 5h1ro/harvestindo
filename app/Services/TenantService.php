<?php

namespace App\Services;

use App\Models\Tenant;

class TenantService
{
    protected ?Tenant $currentTenant = null;

    public function setTenant(?Tenant $tenant)
    {
        $this->currentTenant = $tenant;
    }

    public function getTenant(): ?Tenant
    {
        return $this->currentTenant;
    }

    public function getTenantId(): ?int
    {
        return $this->currentTenant?->id;
    }
}