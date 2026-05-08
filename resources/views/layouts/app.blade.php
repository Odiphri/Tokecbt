<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokeCBT')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --navy: #0a1931;
            --pink: #f9c4d2;
            --bg: #f5f7fb;
        }

        body {
            background: linear-gradient(180deg, #e9eef8 0%, #f8f5fb 100%);
            color: #0f172a;
        }

        .btn-primary {
            background-color: var(--navy);
            color: white;
        }

        .btn-primary:hover {
            background-color: #091427;
        }

        .link-accent {
            color: var(--pink);
        }
    </style>
</head>
<body class="min-h-screen font-sans bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 py-6">
        <header class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <button onclick="history.back()" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back
                    </button>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-2xl font-bold text-slate-900">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-pink-100 text-pink-700">📘</span>
                        <span>TokeCBT</span>
                    </a>
                </div>
                <p class="text-sm text-slate-600">School management and CBT platform with role-based dashboards.</p>
            </div>
            @auth
                <div class="flex items-center gap-3">
                    <span class="rounded-full bg-slate-200 px-3 py-2 text-sm font-medium text-slate-800">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary px-4 py-2 rounded-lg text-sm">Logout</button>
                    </form>
                </div>
            @endauth
        </header>

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
