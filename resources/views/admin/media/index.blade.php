@extends('layouts.app')

@section('content')

<!-- Upload Section -->
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark mb-6">
    <div class="border-b border-stroke py-4 px-6.5 dark:border-strokedark">
        <h3 class="font-medium text-black dark:text-white">
            Upload Media
        </h3>
    </div>
    <form action="{{ route('media.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="p-6.5 flex items-center gap-4">
            <div class="flex-grow">
                <input type="file" name="file"
                    class="w-full rounded-md border border-stroke p-3 outline-none transition file:mr-4 file:rounded file:border-[0.5px] file:border-stroke file:bg-[#EEEEEE] file:py-1 file:px-2.5 file:text-sm file:font-medium focus:border-primary file:focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:file:border-strokedark dark:file:bg-white/30 dark:file:text-white"
                    required />
            </div>
            <button type="submit"
                class="inline-flex items-center justify-center rounded-md bg-primary py-2 px-6 text-center font-medium text-white hover:bg-opacity-90">
                Upload
            </button>
        </div>
    </form>
</div>

<!-- Library Section -->
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="border-b border-stroke py-4 px-6.5 dark:border-strokedark">
        <h3 class="font-medium text-black dark:text-white">
            Media Library
        </h3>
    </div>

    <!-- Table Header -->
    <div
        class="grid grid-cols-6 border-t border-stroke py-4.5 px-4 dark:border-strokedark sm:grid-cols-6 md:px-6 2xl:px-7.5">
        <div class="col-span-2 flex items-center">
            <p class="font-medium">File</p>
        </div>
        <div class="col-span-1 hidden sm:flex items-center">
            <p class="font-medium">Size</p>
        </div>
        <div class="col-span-1 hidden sm:flex items-center">
            <p class="font-medium">Type</p>
        </div>
        <div class="col-span-1 flex items-center">
            <p class="font-medium">Uploaded At</p>
        </div>
        <div class="col-span-1 flex items-center">
            <p class="font-medium">Actions</p>
        </div>
    </div>

    @foreach($media as $item)
    <div
        class="grid grid-cols-6 border-t border-stroke py-4.5 px-4 dark:border-strokedark sm:grid-cols-6 md:px-6 2xl:px-7.5 hover:bg-gray-2 dark:hover:bg-meta-4">
        <div class="col-span-2 flex items-center gap-3">
            @if(str_contains($item->mime_type, 'image'))
            <img src="{{ Storage::url($item->path) }}" class="h-10 w-10 object-cover rounded"
                alt="{{ $item->original_name }}">
            @else
            <div
                class="h-10 w-10 flex items-center justify-center bg-gray-200 dark:bg-meta-4 rounded text-xs text-gray-500">
                File</div>
            @endif
            <p class="text-sm text-black dark:text-white truncate max-w-[150px] sm:max-w-full"
                title="{{ $item->original_name }}">{{ $item->original_name }}</p>
        </div>
        <div class="col-span-1 hidden sm:flex items-center">
            <p class="text-sm text-black dark:text-white">{{ number_format($item->size / 1024, 2) }} KB</p>
        </div>
        <div class="col-span-1 hidden sm:flex items-center">
            <p class="text-sm text-black dark:text-white">{{ $item->mime_type }}</p>
        </div>
        <div class="col-span-1 flex items-center">
            <p class="text-sm text-black dark:text-white">{{ $item->created_at->format('M d, Y') }}</p>
        </div>
        <div class="col-span-1 flex items-center gap-2">
            <a href="{{ Storage::url($item->path) }}" target="_blank" class="hover:text-primary">View</a>
            <form action="{{ route('media.destroy', $item->id) }}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure you want to delete this file?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="hover:text-danger">Delete</button>
            </form>
        </div>
    </div>
    @endforeach

    <div class="p-4">
        {{ $media->links() }}
    </div>
</div>
@endsection