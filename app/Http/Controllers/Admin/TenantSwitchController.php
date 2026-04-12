<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TenantSwitchController extends Controller
{
    public function update(Request $request)
    {
        $request->validate(['tenant_id' => 'required|exists:tenants,id']);
        session(['active_tenant_id' => $request->tenant_id]);

        return back()->with('success', 'Active tenant changed.');
    }
}