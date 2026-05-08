@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Admin Dashboard</h1>
                    <p class="text-slate-500 mt-2">Manage users, roles, classes, exams, and bursary settings.</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-pink-100 px-4 py-2 text-sm font-semibold text-pink-700">Admin</span>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-4 mb-8">
            <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-200 p-6 bg-gradient-to-br from-blue-50 to-blue-100 hover:shadow-lg transition">
                <p class="text-sm uppercase tracking-[0.2em] text-blue-700 font-semibold">User Management</p>
                <p class="mt-4 text-3xl font-semibold text-blue-900">→</p>
            </a>
            <a href="{{ route('admin.classes.index') }}" class="rounded-lg border border-slate-200 p-6 bg-gradient-to-br from-green-50 to-green-100 hover:shadow-lg transition">
                <p class="text-sm uppercase tracking-[0.2em] text-green-700 font-semibold">Class Management</p>
                <p class="mt-4 text-3xl font-semibold text-green-900">→</p>
            </a>
            <a href="{{ route('admin.subjects.index') }}" class="rounded-lg border border-slate-200 p-6 bg-gradient-to-br from-purple-50 to-purple-100 hover:shadow-lg transition">
                <p class="text-sm uppercase tracking-[0.2em] text-purple-700 font-semibold">Subject Management</p>
                <p class="mt-4 text-3xl font-semibold text-purple-900">→</p>
            </a>
            <a href="{{ route('admin.exams.index') }}" class="rounded-lg border border-slate-200 p-6 bg-gradient-to-br from-red-50 to-red-100 hover:shadow-lg transition">
                <p class="text-sm uppercase tracking-[0.2em] text-red-700 font-semibold">Exam Management</p>
                <p class="mt-4 text-3xl font-semibold text-red-900">→</p>
            </a>
        </div>

        <div class="grid gap-6 md:grid-cols-4 mb-8">
            <div class="rounded-lg border border-slate-200 p-6 bg-slate-50">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Students</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ \App\Models\User::whereHas('role', function($q) { $q->where('slug', 'student'); })->count() }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-6 bg-slate-50">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Teachers</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ \App\Models\User::whereHas('role', function($q) { $q->where('slug', 'teacher'); })->count() }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-6 bg-slate-50">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Classes</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ \App\Models\ClassRoom::count() }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-6 bg-slate-50">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Subjects</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ \App\Models\Subject::count() }}</p>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="rounded-lg border border-slate-200 p-6 bg-slate-50">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Exams</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ \App\Models\Exam::count() }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-6 bg-slate-50">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Active Users</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ \App\Models\User::where('status', 'active')->count() }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-6 bg-slate-50">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Published Exams</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ \App\Models\Exam::where('status', 'published')->count() }}</p>
            </div>
        </div>
    </div>
@endsection
