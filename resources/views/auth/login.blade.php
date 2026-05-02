<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — MB Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-text {
            background: linear-gradient(135deg, #6d28d9, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-gray-950 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">

    {{-- Header --}}
    <div class="text-center mb-8">
        <a href="{{ route('home') }}" class="inline-block mb-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-violet-700 to-violet-900
                        flex items-center justify-center mx-auto shadow-lg shadow-violet-900/50">
                <span class="text-2xl font-black text-white">MB</span>
            </div>
        </a>
        <h1 class="text-2xl font-bold text-white">Portfolio Admin</h1>
        <p class="text-gray-400 text-sm mt-1">Sign in to manage your skills & certifications</p>
    </div>

    {{-- Card --}}
    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">

        @if(session('success'))
        <div class="bg-emerald-900/30 border border-emerald-800 text-emerald-300 text-sm rounded-xl px-4 py-3 mb-5">
            {{ session('success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-400 mb-1.5">Email Address</label>
                <input type="email"
                       name="email"
                       value="{{ old('email', 'webessaouira6@gmail.com') }}"
                       class="w-full bg-gray-800 border {{ $errors->has('email') ? 'border-red-600' : 'border-gray-700' }}
                              rounded-xl px-4 py-2.5 text-gray-100 placeholder-gray-600
                              focus:outline-none focus:ring-2 focus:ring-violet-600 focus:border-transparent"
                       placeholder="your@email.com"
                       required autofocus>
                @error('email')
                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-400 mb-1.5">Password</label>
                <input type="password"
                       name="password"
                       class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-2.5
                              text-gray-100 placeholder-gray-600
                              focus:outline-none focus:ring-2 focus:ring-violet-600"
                       placeholder="••••••••"
                       required>
                @error('password')
                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember me --}}
            <div class="flex items-center mb-6">
                <input type="checkbox" name="remember" id="remember"
                       class="w-4 h-4 text-violet-600 bg-gray-800 border-gray-700 rounded">
                <label for="remember" class="ml-2 text-sm text-gray-400">Remember me</label>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-violet-700 hover:bg-violet-600 text-white font-semibold
                           rounded-xl transition-all">
                Sign In
            </button>
        </form>

        {{-- Demo hint --}}
        <div class="mt-5 p-3 bg-gray-800/50 rounded-xl border border-gray-700">
            <p class="text-xs text-gray-500 font-medium mb-1">Demo credentials:</p>
            <p class="text-xs text-gray-400 font-mono">webessaouira6@gmail.com / password</p>
        </div>
    </div>

    <p class="text-center mt-4">
        <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-gray-300 transition-colors">
            ← Back to portfolio
        </a>
    </p>
</div>

</body>
</html>
