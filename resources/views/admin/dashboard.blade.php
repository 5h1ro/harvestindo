@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">
    <!-- Card Item -->
    <div class="rounded-sm border border-stroke bg-white py-6 px-7.5 shadow-default dark:border-gray-800 dark:bg-black">
        <div class="mt-4 flex items-end justify-between">
            <div>
                <h4 class="text-title-md font-bold text-black dark:text-white">Welcome, Admin</h4>
                <span class="text-sm font-medium text-black dark:text-white">Use the navbar dropdown to switch tenant
                    contexts.</span>
            </div>
        </div>
    </div>

    <div class="rounded-sm border border-stroke bg-white py-6 px-7.5 shadow-default dark:border-gray-800 dark:bg-black">
        <div class="mt-4 flex items-end justify-between">
            <div>
                <h4 class="text-title-md font-bold text-black dark:text-white">Active Tenant</h4>
                <span class="text-sm font-medium text-black dark:text-white">
                    @if(app(\App\Services\TenantService::class)->getTenant())
                    {{ app(\App\Services\TenantService::class)->getTenant()->name }}
                    @else
                    No tenant selected
                    @endif
                </span>
            </div>
        </div>
    </div>
</div>
@endsection