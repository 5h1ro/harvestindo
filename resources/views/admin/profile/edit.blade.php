@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default p-6 dark:bg-black dark:border-gray-800">
    <div class="mb-4 flex items-center justify-between">
        <h3 class="font-medium text-black dark:text-white">Edit Profile</h3>
    </div>

    @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                class="w-full rounded border-[1.5px] border-stroke p-3 dark:bg-form-input dark:border-gray-800"
                required />
            @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                class="w-full rounded border-[1.5px] border-stroke p-3 dark:bg-form-input dark:border-gray-800"
                required />
            @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save Changes</button>
            <a href="{{ route('profile.password') }}" class="px-4 py-2 bg-gray-500 text-white rounded">Change
                Password</a>
        </div>
    </form>
</div>
@endsection