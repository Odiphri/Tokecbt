@extends('layouts.app')

@section('title', 'CBT Dashboard')

@section('content')
    <div class="bg-white rounded-3xl shadow-lg p-8">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">CBT Dashboard</h1>
                <p class="text-slate-500 mt-2">Create and manage exams, questions, and exam settings.</p>
            </div>
            <span class="inline-flex items-center rounded-full bg-pink-100 px-4 py-2 text-sm font-semibold text-pink-700">CBT Personnel</span>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 p-6 bg-slate-50">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Active Exams</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">0</p>
            </div>
            <div class="rounded-3xl border border-slate-200 p-6 bg-slate-50">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Questions Created</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">0</p>
            </div>
        </div>
    </div>
@endsection
