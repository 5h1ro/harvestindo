@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default p-6 dark:bg-black dark:border-gray-800">
    <div class="mb-4 flex items-center justify-between">
        <h3 class="font-medium text-black dark:text-white">Edit Post</h3>
        <a href="{{ route('posts.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded">Back</a>
    </div>

    <form method="POST" action="{{ route('posts.update', $post->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-4">
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Title</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}"
                class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                required />
            @error('title')<span class="text-error-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $post->slug) }}"
                class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                required />
            @error('slug')<span class="text-error-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Excerpt / Short
                Description</label>
            <textarea name="excerpt" rows="3" placeholder="Brief summary..."
                class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('excerpt', $post->excerpt) }}</textarea>
            @error('excerpt')<span class="text-error-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Content</label>
            <textarea id="content" name="content" rows="10">{{ old('content', $post->content) }}</textarea>
            @error('content')<span class="text-error-500 text-sm">{{ $message }}</span>@enderror
        </div>

        {{-- Categories Multi-Select --}}
        @php $selectedCategoryIds = old('category_ids', $post->categories->pluck('id')->toArray()); @endphp
        <div class="mb-4" x-data="{
                open: false,
                selected: {{ json_encode($selectedCategoryIds) }},
                options: {{ Js::from($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name])) }},
                toggleOption(id) {
                    if (this.selected.includes(id)) {
                        this.selected = this.selected.filter(i => i !== id);
                    } else {
                        this.selected.push(id);
                    }
                },
                isSelected(id) { return this.selected.includes(id); }
            }" @click.away="open = false">
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Categories</label>

            <template x-for="id in selected" :key="id">
                <input type="hidden" name="category_ids[]" :value="id" />
            </template>

            <div @click="open = !open"
                class="shadow-theme-xs flex min-h-11 cursor-pointer gap-2 rounded-lg border border-gray-300 bg-white px-3 py-2 transition dark:border-gray-700 dark:bg-gray-900">
                <div class="flex flex-1 flex-wrap items-center gap-2">
                    <template x-for="id in selected" :key="id">
                        <div
                            class="group flex items-center justify-center rounded-full border-[0.7px] border-transparent bg-gray-100 py-1 pr-2 pl-2.5 text-sm text-gray-800 hover:border-gray-200 dark:bg-gray-800 dark:text-white/90 dark:hover:border-gray-800">
                            <span x-text="options.find(o => o.id === id)?.name"></span>
                            <button type="button" @click.stop="toggleOption(id)"
                                class="ml-1 text-gray-500 hover:text-gray-700">
                                <svg class="fill-current" width="14" height="14" viewBox="0 0 14 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M3.40717 4.46881C3.11428 4.17591 3.11428 3.70104 3.40717 3.40815C3.70006 3.11525 4.17494 3.11525 4.46783 3.40815L6.99943 5.93975L9.53095 3.40822C9.82385 3.11533 10.2987 3.11533 10.5916 3.40822C10.8845 3.70112 10.8845 4.17599 10.5916 4.46888L8.06009 7.00041L10.5916 9.53193C10.8845 9.82482 10.8845 10.2997 10.5916 10.5926C10.2987 10.8855 9.82385 10.8855 9.53095 10.5926L6.99943 8.06107L4.46783 10.5927C4.17494 10.8856 3.70006 10.8856 3.40717 10.5927C3.11428 10.2998 3.11428 9.8249 3.40717 9.53201L5.93877 7.00041L3.40717 4.46881Z"
                                        fill="" />
                                </svg>
                            </button>
                        </div>
                    </template>
                    <span x-show="selected.length === 0" class="text-sm text-gray-500 dark:text-gray-400">Select
                        categories...</span>
                </div>
                <div class="flex items-start pt-1.5">
                    <svg class="h-5 w-5 shrink-0 text-gray-500 transition-transform dark:text-gray-400"
                        :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
            <div x-show="open"
                class="absolute z-50 mt-1 w-full overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-900"
                style="max-height: 16rem;">
                <div class="overflow-y-auto" style="max-height: 16rem;">
                    <template x-for="option in options" :key="option.id">
                        <div @click="toggleOption(option.id)"
                            class="cursor-pointer border-b border-gray-200 px-4 py-3 text-sm transition last:border-b-0 dark:border-gray-800"
                            :class="isSelected(option.id) ? 'bg-gray-50 dark:bg-gray-800' : ''">
                            <span class="text-gray-800 dark:text-white/90" x-text="option.name"></span>
                            <span x-show="isSelected(option.id)" class="ml-2 text-brand-500">✓</span>
                        </div>
                    </template>
                </div>
            </div>
            @error('category_ids')<span class="text-error-500 text-sm">{{ $message }}</span>@enderror
        </div>

        {{-- Tags Multi-Select --}}
        @php $selectedTagIds = old('tag_ids', $post->tags->pluck('id')->toArray()); @endphp
        <div class="mb-4" x-data="{
                open: false,
                selected: {{ json_encode($selectedTagIds) }},
                options: {{ Js::from($tags->map(fn($t) => ['id' => $t->id, 'name' => $t->name])) }},
                toggleOption(id) {
                    if (this.selected.includes(id)) {
                        this.selected = this.selected.filter(i => i !== id);
                    } else {
                        this.selected.push(id);
                    }
                },
                isSelected(id) { return this.selected.includes(id); }
            }" @click.away="open = false">
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Tags</label>

            <template x-for="id in selected" :key="id">
                <input type="hidden" name="tag_ids[]" :value="id" />
            </template>

            <div @click="open = !open"
                class="shadow-theme-xs flex min-h-11 cursor-pointer gap-2 rounded-lg border border-gray-300 bg-white px-3 py-2 transition dark:border-gray-700 dark:bg-gray-900">
                <div class="flex flex-1 flex-wrap items-center gap-2">
                    <template x-for="id in selected" :key="id">
                        <div
                            class="group flex items-center justify-center rounded-full border-[0.7px] border-transparent bg-gray-100 py-1 pr-2 pl-2.5 text-sm text-gray-800 hover:border-gray-200 dark:bg-gray-800 dark:text-white/90 dark:hover:border-gray-800">
                            <span x-text="options.find(o => o.id === id)?.name"></span>
                            <button type="button" @click.stop="toggleOption(id)"
                                class="ml-1 text-gray-500 hover:text-gray-700">
                                <svg class="fill-current" width="14" height="14" viewBox="0 0 14 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M3.40717 4.46881C3.11428 4.17591 3.11428 3.70104 3.40717 3.40815C3.70006 3.11525 4.17494 3.11525 4.46783 3.40815L6.99943 5.93975L9.53095 3.40822C9.82385 3.11533 10.2987 3.11533 10.5916 3.40822C10.8845 3.70112 10.8845 4.17599 10.5916 4.46888L8.06009 7.00041L10.5916 9.53193C10.8845 9.82482 10.8845 10.2997 10.5916 10.5926C10.2987 10.8855 9.82385 10.8855 9.53095 10.5926L6.99943 8.06107L4.46783 10.5927C4.17494 10.8856 3.70006 10.8856 3.40717 10.5927C3.11428 10.2998 3.11428 9.8249 3.40717 9.53201L5.93877 7.00041L3.40717 4.46881Z"
                                        fill="" />
                                </svg>
                            </button>
                        </div>
                    </template>
                    <span x-show="selected.length === 0" class="text-sm text-gray-500 dark:text-gray-400">Select
                        tags...</span>
                </div>
                <div class="flex items-start pt-1.5">
                    <svg class="h-5 w-5 shrink-0 text-gray-500 transition-transform dark:text-gray-400"
                        :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
            <div x-show="open"
                class="absolute z-50 mt-1 w-full overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-900"
                style="max-height: 16rem;">
                <div class="overflow-y-auto" style="max-height: 16rem;">
                    <template x-for="option in options" :key="option.id">
                        <div @click="toggleOption(option.id)"
                            class="cursor-pointer border-b border-gray-200 px-4 py-3 text-sm transition last:border-b-0 dark:border-gray-800"
                            :class="isSelected(option.id) ? 'bg-gray-50 dark:bg-gray-800' : ''">
                            <span class="text-gray-800 dark:text-white/90" x-text="option.name"></span>
                            <span x-show="isSelected(option.id)" class="ml-2 text-brand-500">✓</span>
                        </div>
                    </template>
                </div>
            </div>
            @error('tag_ids')<span class="text-error-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Status</label>
            <select name="status"
                class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                required>
                <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>Published</option>
            </select>
            @error('status')<span class="text-error-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Thumbnail / Featured
                Image</label>
            @if($post->featured_image)
            <img src="{{ Storage::url($post->featured_image) }}" class="mb-2 h-24 w-auto rounded object-cover"
                alt="Current thumbnail">
            <p class="text-xs text-gray-400 mb-2">Upload new image to replace.</p>
            @endif
            <input type="file" name="featured_image" accept="image/*"
                class="shadow-theme-xs w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 file:mr-4 file:rounded file:border-0 file:bg-gray-100 file:px-3 file:py-1 file:text-sm dark:file:bg-gray-800 dark:file:text-white" />
            @error('featured_image')<span class="text-error-500 text-sm">{{ $message }}</span>@enderror
        </div>

        {{-- is_pinned — TailAdmin checkbox style --}}
        <div class="mb-4 flex items-center gap-4">
            <div x-data="{ checked: {{ old('is_pinned', $post->is_pinned) ? 'true' : 'false' }} }">
                <input type="hidden" name="is_pinned" value="0" />
                <label
                    class="flex cursor-pointer items-center text-sm font-medium text-gray-700 select-none dark:text-gray-400">
                    <div class="relative">
                        <input type="checkbox" name="is_pinned" value="1" id="is_pinned" class="sr-only"
                            x-model="checked" />
                        <div :class="checked ? 'border-brand-500 bg-brand-500' : 'bg-transparent border-gray-300 dark:border-gray-700'"
                            class="hover:border-brand-500 dark:hover:border-brand-500 mr-3 flex h-5 w-5 items-center justify-center rounded-md border-[1.25px]">
                            <span :class="checked ? '' : 'opacity-0'">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.6666 3.5L5.24992 9.91667L2.33325 7" stroke="white"
                                        stroke-width="1.94437" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    Pin this post
                </label>
            </div>

            <div class="flex-grow">
                <input type="number" name="pinned_order" placeholder="Pinned Order"
                    value="{{ old('pinned_order', $post->pinned_order) }}"
                    class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
            </div>
        </div>

        <button type="submit"
            class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
            Update Post
        </button>
    </form>
</div>

<script
    src="https://cdn.tiny.cloud/1/kj0kcue53jef0knyqjm7d1ntw8ky4opr9n0f5o5k05wh24vv/tinymce/6/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#content',
        height: 450,
        menubar: true,
        plugins: 'link image lists code media table',
        toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | image media link | code',
        images_upload_handler: function (blobInfo, success, failure) {
            var formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            fetch('{{ route('posts.tinymce.upload') }}', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(data => success(data.location))
                .catch(() => failure('Upload failed.'));
        }
    });
</script>
@endsection