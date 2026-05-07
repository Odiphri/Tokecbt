@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Class Management</h1>
        <a href="{{ route('admin.classes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            + New Class
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $message }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Class Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Class Teacher</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Students</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Subjects</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classes as $class)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $class->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $class->classTeacher?->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $class->students()->count() }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $class->subjects()->count() }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.classes.show', $class) }}" class="text-blue-600 hover:text-blue-800 text-sm mr-2">View</a>
                            <a href="{{ route('admin.classes.edit', $class) }}" class="text-green-600 hover:text-green-800 text-sm mr-2">Edit</a>
                            <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" class="inline" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No classes found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $classes->links() }}
    </div>
</div>
@endsection
