@extends('layouts.app')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default p-6 dark:bg-black dark:border-gray-800">
    <div class="mb-4 flex items-center justify-between">
        <h3 class="font-medium text-black dark:text-white">Change Password</h3>
        <a href="{{ route('profile.edit') }}" class="px-4 py-2 bg-gray-500 text-white rounded">Back to Profile</a>
    </div>

    @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('profile.password.update') }}">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">Current Password</label>
            <input type="password" name="current_password"
                class="w-full rounded border-[1.5px] border-stroke p-3 dark:bg-form-input dark:border-gray-800"
                required />
            @error('current_password')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">New Password</label>
            <input type="password" name="password"
                class="w-full rounded border-[1.5px] border-stroke p-3 dark:bg-form-input dark:border-gray-800"
                required />
            @error('password')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <div class="mb-4">
            <label class="mb-2 block text-black dark:text-white">Confirm New Password</label>
            <input type="password" name="password_confirmation"
                class="w-full rounded border-[1.5px] border-stroke p-3 dark:bg-form-input dark:border-gray-800"
                required />
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Change Password</button>
    </form>
</div>
@endsection