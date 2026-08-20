<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - HamroMenu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFFDF1] min-h-screen flex items-center justify-center p-4 font-sans antialiased">

    <div class="absolute top-0 right-0 w-96 h-96 bg-[#FFCE99]/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-[#607456]/5 rounded-full blur-3xl"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="text-center mb-8">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 group">
                <div class="w-10 h-10 bg-[#FF9644] rounded-lg flex items-center justify-center text-white transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="text-2xl font-serif font-bold text-[#562F00]">
                    Hamro<span class="text-[#FF9644]">Menu</span>
                </span>
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-[#FFCE99]/40 p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-serif font-bold text-[#562F00] mb-2">Welcome Back</h1>
                <p class="text-[#8B5E34]">Sign in to your account</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('status'))
                <div class="mb-6 bg-[#607456]/10 border border-[#607456]/20 text-[#607456] px-4 py-3 rounded-lg text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-[#562F00] mb-1.5">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                        class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644]"
                        placeholder="you@example.com"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-[#562F00] mb-1.5">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="w-full px-4 py-3 rounded-lg border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644]"
                        placeholder="Enter your password"
                    >
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="checkbox"
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-[#FFCE99] text-[#FF9644] focus:ring-[#FF9644]/50"
                        >
                        <span class="text-sm text-[#8B5E34]">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-[#FF9644] hover:text-[#E8833A] font-medium transition-colors">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center px-6 py-3.5 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0">
                    Sign In
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-[#8B5E34]">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-[#FF9644] hover:text-[#E8833A] font-semibold transition-colors">
                        Register
                    </a>
                </p>
            </div>
        </div>

        <p class="text-center text-xs text-[#8B5E34]/60 mt-6">
            &copy; {{ date('Y') }} HamroMenu. All rights reserved.
        </p>
    </div>
</body>
</html>
