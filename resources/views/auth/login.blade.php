<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TokeCBT School Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --navy-blue: #0a1931;
            --light-pink: #f9c4d2;
        }

        body {
            background: linear-gradient(135deg, var(--navy-blue) 0%, #1a2f4d 100%);
            min-height: 100vh;
        }

        .btn-primary {
            background-color: var(--navy-blue);
            color: white;
        }

        .btn-primary:hover {
            background-color: #051425;
        }

        .input-focus:focus {
            border-color: var(--light-pink);
            box-shadow: 0 0 0 3px rgba(249, 196, 210, 0.1);
        }

        .badge-accent {
            background-color: var(--light-pink);
            color: var(--navy-blue);
        }
    </style>
</head>
<body class="font-sans">
    <div class="flex items-center justify-center min-h-screen px-4 py-12">
        <div class="w-full max-w-md">
            <!-- Logo/Header -->
            <div class="text-center mb-8">
                <div class="inline-block mb-4">
                    <div class="w-16 h-16 rounded-full" style="background-color: var(--light-pink);" class="flex items-center justify-center">
                        <span class="text-2xl font-bold" style="color: var(--navy-blue);">📚</span>
                    </div>
                </div>
                <h1 class="text-4xl font-bold text-white mb-2">TokeCBT</h1>
                <p class="text-gray-300">School Management & CBT System</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-lg shadow-2xl p-8 mb-6">
                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        @foreach ($errors->all() as $error)
                            <p class="text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg input-focus transition-all"
                            placeholder="Enter your email"
                        >
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg input-focus transition-all"
                            placeholder="Enter your password"
                        >
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember" 
                            class="h-4 w-4 rounded"
                            style="accent-color: var(--light-pink);"
                        >
                        <label for="remember" class="ml-2 text-sm text-gray-600">
                            Remember me
                        </label>
                    </div>

                    <!-- Login Button -->
                    <button 
                        type="submit" 
                        class="w-full btn-primary font-semibold py-2 px-4 rounded-lg transition-all hover:shadow-lg"
                    >
                        Sign In
                    </button>
                </form>

                <!-- Divider -->
                <div class="my-6 relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Test Credentials</span>
                    </div>
                </div>

                <!-- Test Credentials -->
                <div class="space-y-2 text-sm">
                    <div class="p-3 bg-gray-50 rounded border border-gray-200">
                        <p class="font-semibold mb-1">Admin</p>
                        <p class="text-gray-600">Email: <code class="text-xs bg-gray-200 px-2 py-1 rounded">admin@tokecbt.com</code></p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded border border-gray-200">
                        <p class="font-semibold mb-1">Student</p>
                        <p class="text-gray-600">Email: <code class="text-xs bg-gray-200 px-2 py-1 rounded">student@tokecbt.com</code></p>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-gray-400 text-sm">
                <p>© 2026 TokeCBT. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
