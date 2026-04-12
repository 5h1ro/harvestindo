@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-gray-800 dark:black">
    <div class="border-b border-stroke py-4 px-6.5 dark:border-gray-800">
        <h3 class="font-medium text-black dark:text-white">
            {{ isset($category) ? 'Edit Category' : 'Create Category' }}
        </h3>
    </div>
    <form action="{{ isset($category) ? route('categories.update', $category->id) : route('categories.store') }}"
        method="POST">
        @csrf
        @if(isset($category))
        @method('PUT')
        @endif
        <div class="p-6.5">
            <div class="mb-4.5">
                <label class="mb-2.5 block text-black dark:text-white">Name <span class="text-meta-1">*</span></label>
                <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}"
                    placeholder="Enter category name"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-gray-800 dark:bg-form-input dark:focus:border-primary"
                    required />
            </div>

            <button type="submit" class="flex w-full justify-center rounded bg-primary p-3 font-medium text-gray">
                Save
            </button>
        </div>
    </form>
</div>
@endsection