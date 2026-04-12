@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default p-4 dark:bg-black dark:border-gray-800">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-black dark:text-white">Tags</h2>
        <a href="{{ route('tags.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">
            + Create
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b dark:border-gray-800">
                <th class="py-3 px-4 font-medium text-black dark:text-white">Name</th>
                <th class="py-3 px-4 font-medium text-black dark:text-white">Slug</th>
                <th class="py-3 px-4 font-medium text-black dark:text-white">Posts</th>
                <th class="py-3 px-4 font-medium text-black dark:text-white w-32">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tags as $tag)
            <tr class="border-b dark:border-gray-800">
                <td class="py-3 px-4 text-black dark:text-white">{{ $tag->name }}</td>
                <td class="py-3 px-4 text-gray-500">{{ $tag->slug }}</td>
                <td class="py-3 px-4 text-gray-500">{{ $tag->posts_count }}</td>
                <td class="py-3 px-4 flex gap-2">
                    <a href="{{ route('tags.edit', $tag->id) }}"
                        class="px-3 py-1 bg-yellow-500 text-white rounded text-sm">Edit</a>
                    <form method="POST" action="{{ route('tags.destroy', $tag->id) }}"
                        onsubmit="return confirm('Delete this tag?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded text-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="py-6 text-center text-gray-400">No tags yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $tags->links() }}</div>
</div>
@endsection