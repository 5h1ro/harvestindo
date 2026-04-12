@php
$activeTenant = app(\App\Services\TenantService::class)->getTenant();
$tenants = \App\Models\Tenant::active()->get();
$currentHost = request()->getHost();
$baseDomain = str_replace(['http://', 'https://'], '', config('app.url', 'localhost'));
@endphp
<div class="relative" x-data="{
    dropdownOpen: false,
    toggleDropdown() {
        this.dropdownOpen = !this.dropdownOpen;
    },
    closeDropdown() {
        this.dropdownOpen = false;
    }
}" @click.away="closeDropdown()">
    <!-- Tenant Selector Button -->
    <button
        class="flex items-center text-gray-700 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 px-4 py-2 rounded-lg transition hover:bg-gray-200 dark:hover:bg-gray-700"
        @click.prevent="toggleDropdown()" type="button">
        <span class="block mr-3 font-medium text-theme-sm text-left">
            <span class="block text-xs text-gray-500 uppercase tracking-wide">Currently managing:</span>
            <span class="block text-sm text-black dark:text-white font-bold mt-0.5">
                {{ $activeTenant ? $activeTenant->name : 'Select Tenant' }}
            </span>
        </span>

        <!-- Chevron Icon -->
        <svg class="w-5 h-5 transition-transform duration-200 text-gray-500" :class="{ 'rotate-180': dropdownOpen }"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <!-- Dropdown Start -->
    <div x-show="dropdownOpen" x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 top-full mt-2 flex w-[280px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark z-50"
        style="display: none;">
        <!-- Info text -->
        <div class="block px-3 py-2 border-b border-gray-200 dark:border-gray-800 mb-2">
            <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Available
                Tenants</span>
        </div>

        <!-- Menu Items -->
        <ul class="flex flex-col gap-1 max-h-64 overflow-y-auto no-scrollbar">
            @foreach($tenants as $tenant)
            <li>
                <form action="{{ route('switch.tenant') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                    <button type="submit"
                        class="relative flex flex-col w-full text-left gap-1 px-3 py-2.5 font-medium rounded-lg group text-theme-sm transition-all {{ $activeTenant && $activeTenant->id === $tenant->id ? 'bg-brand-50 bg-opacity-50 text-brand-500 dark:bg-brand-500/10' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300' }}">

                        <span
                            class="block pr-6 text-sm {{ $activeTenant && $activeTenant->id === $tenant->id ? 'font-bold' : '' }}">{{
                            $tenant->name }}</span>
                        <!-- display subdomain.domain -->
                        <span
                            class="block pr-6 text-xs {{ $activeTenant && $activeTenant->id === $tenant->id ? 'text-brand-400' : 'text-gray-500' }}">
                            {{ $tenant->domain ? $tenant->domain : $tenant->subdomain . '.' . $baseDomain }}
                        </span>

                        @if($activeTenant && $activeTenant->id === $tenant->id)
                        <svg class="w-4 h-4 absolute top-1/2 right-3 -translate-y-1/2 text-brand-500" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        @endif
                    </button>
                </form>
            </li>
            @endforeach
        </ul>
    </div>
    <!-- Dropdown End -->
</div>