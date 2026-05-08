@extends('layouts.app')

@section('title', 'Exam Details')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">{{ $exam->title }}</h1>
                        <p class="mt-2 text-slate-600">Exam details and questions</p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.exams.edit', $exam) }}"
                           class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            Edit Exam
                        </a>
                        <a href="{{ route('admin.exams.index') }}"
                           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            Back to Exams
                        </a>
                    </div>
                </div>

                <!-- Exam Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-500">Subject</h3>
                        <p class="text-lg font-semibold text-gray-900">{{ $exam->subject->name }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-500">Class</h3>
                        <p class="text-lg font-semibold text-gray-900">{{ $exam->class->name }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-500">Duration</h3>
                        <p class="text-lg font-semibold text-gray-900">{{ $exam->duration_minutes }} minutes</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-500">Start Time</h3>
                        <p class="text-lg font-semibold text-gray-900">{{ $exam->start_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-500">End Time</h3>
                        <p class="text-lg font-semibold text-gray-900">{{ $exam->end_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-500">Status</h3>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                            @if($exam->status === 'published') bg-green-100 text-green-800
                            @elseif($exam->status === 'draft') bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($exam->status) }}
                        </span>
                    </div>
                </div>

                <!-- Settings -->
                <div class="bg-gray-50 p-4 rounded-lg mb-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Exam Settings</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <span class="text-sm text-gray-600">Question Shuffle:</span>
                            <span class="ml-2 text-sm font-medium {{ $exam->shuffle ? 'text-green-600' : 'text-gray-500' }}">
                                {{ $exam->shuffle ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm text-gray-600">Results Enabled:</span>
                            <span class="ml-2 text-sm font-medium {{ $exam->result_enabled ? 'text-green-600' : 'text-gray-500' }}">
                                {{ $exam->result_enabled ? 'Yes' : 'No' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Questions Section -->
                <div class="border-t pt-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">Questions ({{ $exam->questions->count() }})</h2>
                        <a href="#" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            + Add Questions
                        </a>
                    </div>

                    @if($exam->questions->count() > 0)
                        <div class="space-y-4">
                            @foreach($exam->questions as $index => $question)
                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h3 class="text-lg font-medium text-gray-900 mb-3">
                                                Question {{ $index + 1 }}
                                            </h3>
                                            <div class="text-gray-700 mb-4">
                                                {!! nl2br(e($question->question_text)) !!}
                                            </div>

                                            @if($question->image_path)
                                                <div class="mb-4">
                                                    <img src="{{ asset('storage/' . $question->image_path) }}"
                                                         alt="Question image" class="max-w-md rounded-lg shadow-sm">
                                                </div>
                                            @endif

                                            <div class="space-y-2">
                                                <div class="flex items-center {{ $question->correct_option === 'A' ? 'text-green-600 font-medium' : 'text-gray-600' }}">
                                                    <span class="w-6 h-6 rounded-full border-2 flex items-center justify-center text-xs mr-3
                                                        {{ $question->correct_option === 'A' ? 'border-green-500 bg-green-50' : 'border-gray-300' }}">
                                                        A
                                                    </span>
                                                    {{ $question->option_a }}
                                                </div>
                                                <div class="flex items-center {{ $question->correct_option === 'B' ? 'text-green-600 font-medium' : 'text-gray-600' }}">
                                                    <span class="w-6 h-6 rounded-full border-2 flex items-center justify-center text-xs mr-3
                                                        {{ $question->correct_option === 'B' ? 'border-green-500 bg-green-50' : 'border-gray-300' }}">
                                                        B
                                                    </span>
                                                    {{ $question->option_b }}
                                                </div>
                                                <div class="flex items-center {{ $question->correct_option === 'C' ? 'text-green-600 font-medium' : 'text-gray-600' }}">
                                                    <span class="w-6 h-6 rounded-full border-2 flex items-center justify-center text-xs mr-3
                                                        {{ $question->correct_option === 'C' ? 'border-green-500 bg-green-50' : 'border-gray-300' }}">
                                                        C
                                                    </span>
                                                    {{ $question->option_c }}
                                                </div>
                                                <div class="flex items-center {{ $question->correct_option === 'D' ? 'text-green-600 font-medium' : 'text-gray-600' }}">
                                                    <span class="w-6 h-6 rounded-full border-2 flex items-center justify-center text-xs mr-3
                                                        {{ $question->correct_option === 'D' ? 'border-green-500 bg-green-50' : 'border-gray-300' }}">
                                                        D
                                                    </span>
                                                    {{ $question->option_d }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ml-4 flex space-x-2">
                                            <button class="text-blue-600 hover:text-blue-900 text-sm">Edit</button>
                                            <button class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-gray-400 mb-4">
                                <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No questions added yet</h3>
                            <p class="text-gray-500 mb-4">Add questions to make this exam functional</p>
                            <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                Add First Question
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection