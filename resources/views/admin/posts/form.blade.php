@extends('layouts.app')

@section('content')
<div class="p-6.5" x-data="{ isPinned: {{ isset($post) && $post->is_pinned ? 'true' : 'false' }} }">
    <form action="{{ isset($post) ? route('posts.update', $post->id) : route('posts.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @if(isset($post))
        @method('PUT')
        @endif

        <div class="mb-4.5">
            <label class="mb-2.5 block text-black dark:text-white">Title <span class="text-meta-1">*</span></label>
            <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" placeholder="Post title"
                class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 outline-none transition focus:border-primary active:border-primary">
        </div>

        <div class="mb-4.5">
            <label class="mb-2.5 block text-black dark:text-white">Content <span class="text-meta-1">*</span></label>
            <textarea name="content" rows="6" placeholder="Post content..."
                class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 outline-none transition focus:border-primary active:border-primary">{{ old('content', $post->content ?? '') }}</textarea>
        </div>

        <div class="mb-4.5">
            <label class="mb-2.5 block text-black dark:text-white">Status</label>
            <select name="status"
                class="w-full rounded border border-stroke bg-transparent py-3 px-5 outline-none transition focus:border-primary active:border-primary">
                <option value="draft" {{ old('status', $post->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft
                </option>
                <option value="published" {{ old('status', $post->status ?? 'draft') === 'published' ? 'selected' : ''
                    }}>Published</option>
            </select>
        </div>

        <div class="mb-4.5 flex flex-col gap-4">
            <label class="flex cursor-pointer select-none items-center">
                <div class="relative">
                    <input type="checkbox" name="is_pinned" id="is_pinned" value="1" class="sr-only" x-model="isPinned">
                    <div class="block h-8 w-14 rounded-full bg-meta-9"></div>
                    <div class="dot absolute left-1 top-1 h-6 w-6 rounded-full bg-white transition"
                        :class="{ 'translate-x-full !bg-primary': isPinned }"></div>
                </div>
                <span class="ml-3 font-medium text-black dark:text-white">Pin this post</span>
            </label>
        </div>

        <div class="mb-4.5" x-show="isPinned">
            <label class="mb-2.5 block text-black dark:text-white">Pinned Order</label>
            <input type="number" name="pinned_order" value="{{ old('pinned_order', $post->pinned_order ?? '') }}"
                placeholder="e.g. 1"
                class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 outline-none transition focus:border-primary active:border-primary">
        </div>

        <button type="submit"
            class="flex w-full justify-center rounded bg-primary p-3 font-medium text-gray hover:bg-opacity-90">
            {{ isset($post) ? 'Update Post' : 'Create Post' }}
        </button>
    </form>
</div>
@endsection