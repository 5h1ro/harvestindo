@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default p-4 dark:bg-black dark:border-gray-800">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-black dark:text-white">Categories</h2>
        <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">
            + Create
        </a>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b dark:border-gray-800">
                <th class="py-3 px-4 font-medium text-black dark:text-white">Name</th>
                <th class="py-3 px-4 font-medium text-black dark:text-white">Slug</th>
                <th class="py-3 px-4 font-medium text-black dark:text-white w-32">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr class="border-b dark:border-gray-800">
                <td class="py-3 px-4">{{ $category->name }}</td>
                <td class="py-3 px-4">{{ $category->slug }}</td>
                <td class="py-3 px-4 flex gap-2">
                    <a href="{{ route('categories.edit', $category->id) }}"
                        class="px-3 py-1 bg-yellow-500 text-white rounded">
                        Edit
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
</div>
@endsection