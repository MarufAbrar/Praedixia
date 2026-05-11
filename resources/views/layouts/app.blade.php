<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praedixia - @yield('title', 'Dashboard')</title>
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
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
        .hover\:bg-primary-dark:hover {
            background-color: #e04e4e;
        }
    </style>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-primary">Praedixia</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600 text-sm">{{ auth()->user()->name ?? 'Guest' }}</span>
                    @if(auth()->check())
                        @livewire('auth.logout')
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="py-8">
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>
