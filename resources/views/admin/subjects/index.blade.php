@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Subject Management</h1>
        <a href="{{ route('admin.subjects.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            + New Subject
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
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Subject Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Class</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Teachers</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Exams</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subjects as $subject)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $subject->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $subject->class->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $subject->teachers()->count() }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $subject->exams()->count() }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.subjects.show', $subject) }}" class="text-blue-600 hover:text-blue-800 text-sm mr-2">View</a>
                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="text-green-600 hover:text-green-800 text-sm mr-2">Edit</a>
                            <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" class="inline" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No subjects found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $subjects->links() }}
    </div>
</div>
@endsection
