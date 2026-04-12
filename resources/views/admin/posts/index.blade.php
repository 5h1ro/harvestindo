@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default p-4 dark:bg-black dark:border-gray-800">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-black dark:text-white">Posts</h2>
        <a href="{{ route('posts.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">+ Create</a>
    </div>

    @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b dark:border-gray-800">
                <th class="py-3 px-4 font-medium text-black dark:text-white">Title</th>
                <th class="py-3 px-4 font-medium text-black dark:text-white">Categories</th>
                <th class="py-3 px-4 font-medium text-black dark:text-white">Tags</th>
                <th class="py-3 px-4 font-medium text-black dark:text-white">Status</th>
                <th class="py-3 px-4 font-medium text-black dark:text-white w-32">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr class="border-b dark:border-gray-800">
                <td class="py-3 px-4 text-black dark:text-white">{{ $post->title }}</td>
                <td class="py-3 px-4">
                    @foreach($post->categories as $cat)
                    <span class="inline-block bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded mr-1">{{ $cat->name
                        }}</span>
                    @endforeach
                </td>
                <td class="py-3 px-4">
                    @foreach($post->tags as $tag)
                    <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded mr-1">{{ $tag->name
                        }}</span>
                    @endforeach
                </td>
                <td class="py-3 px-4">
                    <span
                        class="inline-block text-xs px-2 py-0.5 rounded {{ $post->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{
                        $post->status }}</span>
                </td>
                <td class="py-3 px-4 flex gap-2">
                    <a href="{{ route('posts.edit', $post->id) }}"
                        class="px-3 py-1 bg-yellow-500 text-white rounded text-sm">Edit</a>
                    <form method="POST" action="{{ route('posts.destroy', $post->id) }}"
                        onsubmit="return confirm('Delete this post?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded text-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-6 text-center text-gray-400">No posts yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $posts->links() }}</div>
</div>
@endsection