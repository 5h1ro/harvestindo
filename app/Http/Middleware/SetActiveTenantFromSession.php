<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Tenant;
use App\Services\TenantService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetActiveTenantFromSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('tenant_id')) {
            $tenant = Tenant::find(session('tenant_id'));
            if ($tenant) {
                app(TenantService::class)->setTenant($tenant);
            }
        }
        else {
            // Optional fallback: use the first active tenant to prevent errors
            // if an admin logs in but hasn't selected a tenant yet.
            $fallbackTenant = Tenant::where('status', 'active')->first();
            if ($fallbackTenant) {
                session(['tenant_id' => $fallbackTenant->id]);
                app(TenantService::class)->setTenant($fallbackTenant);
            }
        }

        return $next($request);
    }
}