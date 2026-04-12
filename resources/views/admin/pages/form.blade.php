@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-gray-800 dark:bg-black">
    <div class="border-b border-stroke py-4 px-6.5 dark:border-gray-800">
        <h3 class="font-medium text-black dark:text-white">
            {{ isset($page) ? 'Edit Page' : 'Create Page' }}
        </h3>
    </div>
    <form action="{{ isset($page) ? route('pages.update', $page->id) : route('pages.store') }}" method="POST">
        @csrf
        @if(isset($page))
        @method('PUT')
        @endif
        <div class="p-6.5">
            <div class="mb-4.5">
                <label class="mb-2.5 block text-black dark:text-white">Title <span class="text-meta-1">*</span></label>
                <input type="text" name="title" value="{{ old('title', $page->title ?? '') }}"
                    placeholder="Enter page title"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-gray-800 dark:bg-form-input dark:focus:border-primary"
                    required />
            </div>

            <div class="mb-4.5">
                <label class="mb-2.5 block text-black dark:text-white">Content <span
                        class="text-meta-1">*</span></label>
                <textarea name="content" rows="6" placeholder="Enter page content"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-gray-800 dark:bg-form-input dark:focus:border-primary"
                    required>{{ old('content', $page->content ?? '') }}</textarea>
            </div>

            <div class="mb-4.5">
                <label class="mb-2.5 block text-black dark:text-white">Status</label>
                <select name="status"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary dark:border-gray-800 dark:bg-form-input dark:focus:border-primary">
                    <option value="draft" {{ old('status', $page->status ?? '') == 'draft' ? 'selected' : '' }}>Draft
                    </option>
                    <option value="published" {{ old('status', $page->status ?? '') == 'published' ? 'selected' : ''
                        }}>Published</option>
                </select>
            </div>

            <button type="submit" class="flex w-full justify-center rounded bg-primary p-3 font-medium text-gray">
                Save
            </button>
        </div>
    </form>
</div>
@endsection