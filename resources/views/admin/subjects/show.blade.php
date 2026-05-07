@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ $subject->name }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.subjects.edit', $subject) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <a href="{{ route('admin.subjects.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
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
            <p class="text-sm text-gray-600 font-semibold">Class</p>
            <p class="text-lg font-bold text-gray-900">{{ $subject->class->name }}</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-4">
            <p class="text-sm text-gray-600 font-semibold">Teachers</p>
            <p class="text-lg font-bold text-gray-900">{{ $subject->teachers()->count() }}</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-4">
            <p class="text-sm text-gray-600 font-semibold">Exams</p>
            <p class="text-lg font-bold text-gray-900">{{ $subject->exams()->count() }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" onsubmit="return confirm('Delete this subject? This action cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
            Delete Subject
        </button>
    </form>
</div>
@endsection
