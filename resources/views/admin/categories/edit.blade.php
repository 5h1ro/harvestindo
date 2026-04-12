@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default p-6 dark:bg-black dark:border-gray-800">
    <div class="mb-4 flex items-center justify-between">
        <h3 class="font-medium text-black dark:text-white">Edit Category</h3>
        <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded">
            Back
        </a>
    </div>

    <form method="POST" action="{{ route('categories.update', $category->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">Name</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}"
                class="w-full rounded border-[1.5px] border-stroke p-3 dark:bg-form-input dark:border-gray-800"
                required />
            @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}"
                class="w-full rounded border-[1.5px] border-stroke p-3 dark:bg-form-input dark:border-gray-800"
                required />
            @error('slug')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
            Update
        </button>
    </form>
</div>
@endsection