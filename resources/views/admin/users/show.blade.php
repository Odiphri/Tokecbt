@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                Back
            </a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $message }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-600 font-semibold">Email</p>
                <p class="text-lg text-gray-900">{{ $user->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600 font-semibold">Role</p>
                <p class="text-lg">
                    <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full font-semibold">
                        {{ $user->role->name ?? 'N/A' }}
                    </span>
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-600 font-semibold">Class</p>
                <p class="text-lg text-gray-900">{{ $user->class?->name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600 font-semibold">Status</p>
                <p class="text-lg">
                    <span class="inline-block text-sm px-3 py-1 rounded-full font-semibold
                        {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-600 font-semibold">Created</p>
                <p class="text-lg text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600 font-semibold">Last Updated</p>
                <p class="text-lg text-gray-900">{{ $user->updated_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user? This action cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
            Delete User
        </button>
    </form>
</div>
@endsection
