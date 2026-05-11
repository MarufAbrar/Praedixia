<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in to Praedixia</title>
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .bg-primary {
            background-color: #ff5757;
        }
        .bg-primary-dark {
            background-color: #e04e4e;
        }
        .text-primary {
            color: #ff5757;
        }
        .border-primary {
            border-color: #ff5757;
        }
        .ring-primary {
            --tw-ring-color: #ff5757;
        }
        .focus\:ring-primary:focus {
            --tw-ring-color: #ff5757;
        }
        .focus\:border-primary:focus {
            border-color: #ff5757;
        }
        .hover\:bg-primary-dark:hover {
            background-color: #e04e4e;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">

        <!-- Left Side - Brand Section (Clerk Style) -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-[#ff5757] to-[#e04e4e] relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800">
                    <pattern id="pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="1" fill="white" />
                    </pattern>
                    <rect width="100%" height="100%" fill="url(#pattern)" />
                </svg>
            </div>

            <div class="relative z-10 flex flex-col justify-between p-12 h-full">
                <div>
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                            <span class="text-2xl text-[#ff5757] font-bold">P</span>
                        </div>
                        <span class="text-white text-2xl font-semibold">Praedixia</span>
                    </div>
                </div>

                <div class="space-y-6">
                    <h1 class="text-4xl font-bold text-white leading-tight">
                        Predict outbreaks.<br>
                        Prevent suffering.<br>
                        Protect communities.
                    </h1>
                    <p class="text-white text-opacity-90 text-lg">
                        AI-powered early warning system for disease outbreaks in vulnerable communities.
                    </p>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4 pt-8">
                        <div>
                            <div class="text-2xl font-bold text-white">3x</div>
                            <div class="text-sm text-white text-opacity-80">Faster response</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-white">24/7</div>
                            <div class="text-sm text-white text-opacity-80">Real-time monitoring</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-white">100+</div>
                            <div class="text-sm text-white text-opacity-80">Communities protected</div>
                        </div>
                    </div>
                </div>

                <div class="text-white text-opacity-60 text-sm">
                    © 2025 Praedixia. All rights reserved.
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12">
            <div class="w-full max-w-md">

                <!-- Mobile Logo (visible only on mobile) -->
                <div class="lg:hidden text-center mb-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-primary rounded-xl mb-3">
                        <span class="text-2xl text-white font-bold">P</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Praedixia</h2>
                    <p class="text-sm text-gray-500 mt-1">Sign in to your account</p>
                </div>

                <!-- Header -->
                <div class="hidden lg:block mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
                    <p class="text-sm text-gray-500 mt-1">Sign in to access the early warning system</p>
                </div>

                <!-- Login Form -->
                <form wire:submit.prevent="login" class="space-y-6">
                    @if($errorMessage)
                        <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 flex items-start space-x-3">
                            <svg class="w-5 h-5 text-red-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-sm text-red-700">{{ $errorMessage }}</p>
                        </div>
                    @endif

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <input
                                wire:model="email"
                                id="email"
                                type="email"
                                required
                                placeholder="name@example.com"
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition duration-200"
                            >
                        </div>
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <input
                                wire:model="password"
                                id="password"
                                type="password"
                                required
                                placeholder="••••••••"
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition duration-200"
                            >
                        </div>
                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl text-sm font-semibold text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-200 shadow-sm"
                    >
                        Sign in
                    </button>
                </form>

                <!-- Demo Credentials Card -->
                <div class="mt-8 bg-gray-50 rounded-xl border border-gray-100 p-5">
                    <div class="flex items-center space-x-2 mb-3">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Demo Access</span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between p-2 bg-white rounded-lg border border-gray-100">
                            <div>
                                <p class="text-xs text-gray-500">Community Health Worker</p>
                                <p class="text-sm font-mono text-gray-700">chw@praedixia.com</p>
                            </div>
                            <button
                                onclick="copyToClipboard('chw@praedixia.com')"
                                class="text-xs text-primary hover:text-primary-dark"
                            >
                                Copy
                            </button>
                        </div>
                        <div class="flex items-center justify-between p-2 bg-white rounded-lg border border-gray-100">
                            <div>
                                <p class="text-xs text-gray-500">Health Official</p>
                                <p class="text-sm font-mono text-gray-700">official@praedixia.com</p>
                            </div>
                            <button
                                onclick="copyToClipboard('official@praedixia.com')"
                                class="text-xs text-primary hover:text-primary-dark"
                            >
                                Copy
                            </button>
                        </div>
                        <div class="text-center text-xs text-gray-400 pt-1">
                            Password for both accounts: <span class="font-mono font-medium">password</span>
                        </div>
                    </div>
                </div>

                <!-- Back to Home Link -->
                <div class="mt-6 text-center">
                    <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-primary transition duration-200">
                        ← Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            // Optional: Show a temporary toast notification
            const btn = event.target;
            const originalText = btn.innerText;
            btn.innerText = 'Copied!';
            setTimeout(() => {
                btn.innerText = originalText;
            }, 2000);
        }
    </script>

    @livewireScripts
</body>
</html>
