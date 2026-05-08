<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Subject;
use App\Models\ClassRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with(['subject', 'class', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $subjects = Subject::all();
        $classes = ClassRoom::all();

        return view('admin.exams.create', compact('subjects', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'duration_minutes' => 'required|integer|min:5|max:480',
            'start_at' => 'required|date|after:now',
            'end_at' => 'required|date|after:start_at',
            'shuffle' => 'boolean',
            'result_enabled' => 'boolean',
        ]);

        Exam::create([
            'title' => $request->title,
            'subject_id' => $request->subject_id,
            'class_id' => $request->class_id,
            'created_by' => Auth::id(),
            'duration_minutes' => $request->duration_minutes,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
            'shuffle' => $request->boolean('shuffle'),
            'result_enabled' => $request->boolean('result_enabled'),
            'status' => 'draft',
        ]);

        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam created successfully!');
    }

    public function show(Exam $exam)
    {
        $exam->load(['subject', 'class', 'creator', 'questions']);

        return view('admin.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $subjects = Subject::all();
        $classes = ClassRoom::all();

        return view('admin.exams.edit', compact('exam', 'subjects', 'classes'));
    }

    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'duration_minutes' => 'required|integer|min:5|max:480',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'shuffle' => 'boolean',
            'result_enabled' => 'boolean',
            'status' => 'required|in:draft,published,archived',
        ]);

        $exam->update([
            'title' => $request->title,
            'subject_id' => $request->subject_id,
            'class_id' => $request->class_id,
            'duration_minutes' => $request->duration_minutes,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
            'shuffle' => $request->boolean('shuffle'),
            'result_enabled' => $request->boolean('result_enabled'),
            'status' => $request->status,
        ]);

        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam updated successfully!');
    }

    public function destroy(Exam $exam)
    {
        // Check if exam has attempts
        if ($exam->attempts()->count() > 0) {
            return redirect()->route('admin.exams.index')
                ->with('error', 'Cannot delete exam that has been attempted by students.');
        }

        $exam->delete();

        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam deleted successfully!');
    }

    public function publish(Exam $exam)
    {
        $exam->update(['status' => 'published']);

        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam published successfully!');
    }

    public function archive(Exam $exam)
    {
        $exam->update(['status' => 'archived']);

        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam archived successfully!');
    }
}