@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ $classRoom->name }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.classes.edit', $classRoom) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <a href="{{ route('admin.classes.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                Back
            </a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $message }}
        </div>
    @endif

    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white shadow-md rounded-lg p-4">
            <p class="text-sm text-gray-600 font-semibold">Class Teacher</p>
            <p class="text-lg font-bold text-gray-900">{{ $classRoom->classTeacher?->name ?? '-' }}</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-4">
            <p class="text-sm text-gray-600 font-semibold">Students</p>
            <p class="text-lg font-bold text-gray-900">{{ $students->total() }}</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-4">
            <p class="text-sm text-gray-600 font-semibold">Subjects</p>
            <p class="text-lg font-bold text-gray-900">{{ $classRoom->subjects()->count() }}</p>
        </div>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-4">Students</h2>
    <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $student->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $student->email }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-block text-xs px-2 py-1 rounded-full font-semibold
                                {{ $student->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($student->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">No students in this class</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mb-4">
        {{ $students->links() }}
    </div>

    <form method="POST" action="{{ route('admin.classes.destroy', $classRoom) }}" onsubmit="return confirm('Delete this class? This action cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
            Delete Class
        </button>
    </form>
</div>
@endsection
