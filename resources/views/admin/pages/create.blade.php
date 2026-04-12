@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default p-6 dark:bg-black dark:border-gray-800">
    <div class="mb-4 flex items-center justify-between">
        <h3 class="font-medium text-black dark:text-white">Create Page</h3>
        <a href="{{ route('pages.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded">
            Back
        </a>
    </div>

    <form method="POST" action="{{ route('pages.store') }}">
        @csrf
        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                class="w-full rounded border-[1.5px] border-stroke p-3 dark:bg-form-input dark:border-gray-800"
                required />
            @error('title')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">Slug</label>
            <input type="text" name="slug" value="{{ old('slug') }}"
                class="w-full rounded border-[1.5px] border-stroke p-3 dark:bg-form-input dark:border-gray-800"
                required />
            @error('slug')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">Content</label>
            <textarea id="content" name="content" rows="6">{{ old('content') }}</textarea>
            @error('content')<span class="text-red-500 text-sm dark:bg-form-input dark:border-gray-800">{{ $message
                }}</span>@enderror
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
            Save
        </button>
    </form>
</div>

<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#content',
        height: 400,
        menubar: false,
        plugins: 'link image lists code',
        toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | code'
    });
</script>
@endsection