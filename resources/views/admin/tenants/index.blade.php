@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="py-6 px-4 md:px-6 xl:px-7.5 flex justify-between">
        <h4 class="text-xl font-semibold text-black dark:text-white">All Tenants</h4>
        <a href="{{ route('tenants.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-primary py-2 px-4 text-center font-medium text-white hover:bg-opacity-90">Add
            Tenant</a>
    </div>

    <!-- Table Header -->
    <div
        class="grid grid-cols-6 border-t border-stroke py-4.5 px-4 dark:border-strokedark sm:grid-cols-8 md:px-6 2xl:px-7.5">
        <div class="col-span-2 flex items-center">
            <p class="font-medium">Name</p>
        </div>
        <div class="col-span-2 hidden sm:flex items-center">
            <p class="font-medium">Subdomain/Domain</p>
        </div>
        <div class="col-span-1 flex items-center">
            <p class="font-medium">Status</p>
        </div>
        <div class="col-span-2 hidden sm:flex items-center">
            <p class="font-medium">Created</p>
        </div>
        <div class="col-span-1 flex items-center">
            <p class="font-medium">Actions</p>
        </div>
    </div>

    @foreach($tenants as $tenant)
    <div
        class="grid grid-cols-6 border-t border-stroke py-4.5 px-4 dark:border-strokedark sm:grid-cols-8 md:px-6 2xl:px-7.5 hover:bg-gray-2 dark:hover:bg-meta-4">
        <div class="col-span-2 flex items-center">
            <p class="text-sm text-black dark:text-white">{{ $tenant->name }}</p>
        </div>
        <div class="col-span-2 hidden sm:flex items-center">
            <p class="text-sm text-black dark:text-white">{{ $tenant->domain ?: $tenant->subdomain }}</p>
        </div>
        <div class="col-span-1 flex items-center">
            <span
                class="inline-flex rounded-full bg-opacity-10 py-1 px-3 text-sm font-medium {{ $tenant->status === 'active' ? 'bg-success text-success' : 'bg-warning text-warning' }}">
                {{ ucfirst($tenant->status) }}
            </span>
        </div>
        <div class="col-span-2 hidden sm:flex items-center">
            <p class="text-sm text-black dark:text-white">{{ $tenant->created_at->format('M d, Y') }}</p>
        </div>
        <div class="col-span-1 flex items-center gap-2">
            <a href="{{ route('tenants.edit', $tenant->id) }}" class="hover:text-primary">Edit</a>
            <form action="{{ route('tenants.destroy', $tenant->id) }}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="hover:text-danger">Delete</button>
            </form>
        </div>
    </div>
    @endforeach

    <div class="p-4">
        {{ $tenants->links() }}
    </div>
</div>
@endsection