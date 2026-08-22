<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forgot Password - HamroMenu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center" style="background-color: #FFFDF1;">
    <div class="w-full max-w-md px-6">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #FF9644;">
                    <span class="text-white font-bold text-lg">H</span>
                </div>
                <span class="font-serif font-bold text-2xl" style="color: #562F00;">HamroMenu</span>
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h2 class="text-xl font-serif font-bold mb-2" style="color: #562F00;">Forgot Password?</h2>
            <p class="text-sm text-gray-500 mb-6">Enter your email address and we'll send you a link to reset your password.</p>

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-green-700">{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('password.request') }}">
                @csrf
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium mb-1.5" style="color: #562F00;">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-[#FF9644] focus:ring-[#FF9644] text-sm px-4 py-2.5"
                        placeholder="Enter your email">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-lg text-white text-sm font-medium transition-colors shadow-sm"
                    style="background-color: #FF9644;" onmouseover="this.style.backgroundColor='#E8833A'" onmouseout="this.style.backgroundColor='#FF9644'">
                    Send Reset Link
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm font-medium hover:underline" style="color: #FF9644;">
                    &larr; Back to Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
