@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="border-b border-stroke py-4 px-6.5 dark:border-strokedark">
        <h3 class="font-medium text-black dark:text-white">
            {{ isset($tenant) ? 'Edit Tenant' : 'Create Tenant' }}
        </h3>
    </div>
    <form action="{{ isset($tenant) ? route('tenants.update', $tenant->id) : route('tenants.store') }}" method="POST">
        @csrf
        @if(isset($tenant))
        @method('PUT')
        @endif
        <div class="p-6.5">
            <div class="mb-4.5">
                <label class="mb-2.5 block text-black dark:text-white">Name <span class="text-meta-1">*</span></label>
                <input type="text" name="name" value="{{ old('name', $tenant->name ?? '') }}"
                    placeholder="Enter tenant name"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary"
                    required />
            </div>

            <div class="mb-4.5">
                <label class="mb-2.5 block text-black dark:text-white">Subdomain <span
                        class="text-meta-1">*</span></label>
                <input type="text" name="subdomain" value="{{ old('subdomain', $tenant->subdomain ?? '') }}"
                    placeholder="example: blog"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary"
                    required />
            </div>

            <div class="mb-4.5">
                <label class="mb-2.5 block text-black dark:text-white">Custom Domain (Optional)</label>
                <input type="text" name="domain" value="{{ old('domain', $tenant->domain ?? '') }}"
                    placeholder="example: myblog.com"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary" />
            </div>

            <div class="mb-4.5">
                <label class="mb-2.5 block text-black dark:text-white">Status</label>
                <select name="status"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary">
                    <option value="active" {{ old('status', $tenant->status ?? '') == 'active' ? 'selected' : ''
                        }}>Active</option>
                    <option value="inactive" {{ old('status', $tenant->status ?? '') == 'inactive' ? 'selected' : ''
                        }}>Inactive</option>
                </select>
            </div>

            <button type="submit" class="flex w-full justify-center rounded bg-primary p-3 font-medium text-gray">
                Save
            </button>
        </div>
    </form>
</div>
@endsection