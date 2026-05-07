<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = ClassRoom::with('classTeacher')->paginate(15);
        return view('admin.classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teacherRole = Role::where('slug', 'teacher')->first();
        $teachers = $teacherRole ? User::where('role_id', $teacherRole->id)->get() : collect();
        return view('admin.classes.create', compact('teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:classes,name|max:255',
            'class_teacher_id' => 'nullable|exists:users,id',
        ]);

        ClassRoom::create($validated);

        return redirect()->route('admin.classes.index')
                       ->with('success', 'Class created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassRoom $classRoom)
    {
        $classRoom->load('classTeacher');
        $students = $classRoom->students()->paginate(10);
        return view('admin.classes.show', compact('classRoom', 'students'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassRoom $classRoom)
    {
        $classRoom->load('classTeacher');
        $teacherRole = Role::where('slug', 'teacher')->first();
        $teachers = $teacherRole ? User::where('role_id', $teacherRole->id)->get() : collect();
        return view('admin.classes.edit', compact('classRoom', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassRoom $classRoom)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:classes,name,' . $classRoom->id . '|max:255',
            'class_teacher_id' => 'nullable|exists:users,id',
        ]);

        $classRoom->update($validated);

        return redirect()->route('admin.classes.show', $classRoom)
                       ->with('success', 'Class updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassRoom $classRoom)
    {
        $classRoom->delete();
        return redirect()->route('admin.classes.index')
                       ->with('success', 'Class deleted successfully.');
    }
}
