<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praedixia - @yield('title', 'Dashboard')</title>
    @vite('resources/css/app.css')
    @livewireStyles

    <!-- Alpine.js with Collapse Plugin -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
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
        .bg-primary-light {
            background-color: #fee2e2;
        }
        .text-primary {
            color: #ff5757;
        }
        .border-primary {
            border-color: #ff5757;
        }

        /* Dark Mode Styles */
        [data-theme="dark"] body {
            background-color: #111827;
        }
        [data-theme="dark"] .bg-white {
            background-color: #1f2937;
        }
        [data-theme="dark"] .bg-gray-50 {
            background-color: #111827;
        }
        [data-theme="dark"] .bg-gray-100 {
            background-color: #1f2937;
        }
        [data-theme="dark"] .border-gray-100 {
            border-color: #374151;
        }
        [data-theme="dark"] .text-gray-900 {
            color: #f9fafb;
        }
        [data-theme="dark"] .text-gray-700 {
            color: #d1d5db;
        }
        [data-theme="dark"] .text-gray-600 {
            color: #9ca3af;
        }
        [data-theme="dark"] .text-gray-500 {
            color: #6b7280;
        }
        [data-theme="dark"] .from-gray-50 {
            --tw-gradient-from: #1f2937;
            --tw-gradient-to: #1f2937;
        }
        [data-theme="dark"] .to-white {
            --tw-gradient-to: #1f2937;
        }
        [data-theme="dark"] .hover\:bg-gray-50:hover {
            background-color: #374151;
        }
        [data-theme="dark"] .sidebar-item {
            color: #d1d5db;
        }
        [data-theme="dark"] .sidebar-item:hover {
            background-color: #374151;
        }

        /* Sidebar transitions */
        .sidebar {
            transition: width 0.3s ease;
        }
        .sidebar-collapsed {
            width: 80px;
        }
        .sidebar-expanded {
            width: 280px;
        }
        .sidebar-collapsed .menu-text,
        .sidebar-collapsed .user-details,
        .sidebar-collapsed .logo-text,
        .sidebar-collapsed .subtitle,
        .sidebar-collapsed .group-label {
            display: none;
        }
        .sidebar-collapsed .sidebar-item {
            justify-content: center;
        }
        .sidebar-collapsed .sidebar-item svg {
            margin-right: 0;
        }
        .sidebar-collapsed .w-full.justify-between {
            justify-content: center;
        }

        /* Custom scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: #ff5757;
            border-radius: 4px;
        }
    </style>
</head>
<body class="bg-gray-50" x-data="{
    sidebarCollapsed: false,
    notificationsOpen: false,
    userMenuOpen: false,
    darkMode: localStorage.getItem('darkMode') === 'true',
    activeGroup: localStorage.getItem('activeGroup') || 'reports'
}" x-init="() => {
    $watch('activeGroup', val => localStorage.setItem('activeGroup', val))
    $watch('darkMode', val => {
        localStorage.setItem('darkMode', val)
        document.documentElement.setAttribute('data-theme', val ? 'dark' : 'light')
    })
    if (darkMode) {
        document.documentElement.setAttribute('data-theme', 'dark')
    }
}">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside class="sidebar bg-white shadow-lg border-r border-gray-100 flex flex-col transition-all duration-300"
               :class="sidebarCollapsed ? 'sidebar-collapsed w-20' : 'sidebar-expanded w-72'">

            <!-- Logo Section -->
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center shadow-md">
                        <span class="text-white font-bold text-xl">P</span>
                    </div>
                    <div class="logo-text">
                        <span class="text-xl font-bold text-gray-900">Praedixia</span>
                        <p class="subtitle text-xs text-gray-500 mt-0.5">Early Warning System</p>
                    </div>
                </div>

                <button @click="sidebarCollapsed = !sidebarCollapsed"
                        class="text-gray-400 hover:text-primary transition-colors">
                    <svg x-show="!sidebarCollapsed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                    </svg>
                    <svg x-show="sidebarCollapsed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>

            <!-- User Avatar & Info -->
            <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-primary-dark rounded-full flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-lg">
                                {{ substr(auth()->user()->name ?? 'JD', 0, 2) }}
                            </span>
                        </div>
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                    </div>

                    <div class="user-details flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">
                            {{ auth()->user()->name ?? 'John Doe' }}
                        </p>
                        <p class="text-xs text-gray-500 capitalize">
                            {{ auth()->user()->role ?? 'Health Official' }}
                        </p>
                    </div>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="text-gray-400 hover:text-primary transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                            </svg>
                        </button>

                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-100 py-2 z-50"
                             x-transition style="display: none;">
                            <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Your Profile
                            </a>
                            <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Account Settings
                            </a>
                            <hr class="my-1 border-gray-100">
                            <div class="px-4 py-2">
                                <!-- WORKING LOGOUT FORM -->
                                <form method="POST" action="{{ url('/logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center space-x-3 w-full text-left text-red-600 hover:bg-red-50 px-3 py-2 rounded-lg transition duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        <span class="text-sm font-medium">Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4 space-y-4 overflow-y-auto">
                <!-- Analytics Group -->
                <div>
                    <button @click="activeGroup = activeGroup === 'analytics' ? null : 'analytics'"
                            class="w-full flex items-center justify-between px-2 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider hover:text-primary transition-colors">
                        <span class="menu-text">Analytics</span>
                        <svg class="w-3 h-3 transition-transform" :class="activeGroup === 'analytics' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeGroup === 'analytics'" x-collapse class="space-y-1 mt-2">
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <span class="menu-text text-sm font-medium">Overview</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <span class="menu-text text-sm font-medium">Statistics</span>
                        </a>
                    </div>
                </div>

                <!-- Disease Monitoring Group -->
                <div>
                    <button @click="activeGroup = activeGroup === 'diseases' ? null : 'diseases'"
                            class="w-full flex items-center justify-between px-2 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider hover:text-primary transition-colors">
                        <span class="menu-text">Disease Monitoring</span>
                        <svg class="w-3 h-3 transition-transform" :class="activeGroup === 'diseases' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeGroup === 'diseases'" x-collapse class="space-y-1 mt-2">
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <div class="w-5 h-5 bg-red-100 rounded-full"></div>
                            <span class="menu-text text-sm font-medium">Active Outbreaks</span>
                            <span class="ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">3</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <div class="w-5 h-5 bg-yellow-100 rounded-full"></div>
                            <span class="menu-text text-sm font-medium">Under Investigation</span>
                            <span class="ml-auto bg-yellow-500 text-white text-xs px-1.5 py-0.5 rounded-full">2</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <div class="w-5 h-5 bg-green-100 rounded-full"></div>
                            <span class="menu-text text-sm font-medium">Resolved</span>
                        </a>
                    </div>
                </div>

                <!-- Reports Group -->
                <div>
                    <button @click="activeGroup = activeGroup === 'reports' ? null : 'reports'"
                            class="w-full flex items-center justify-between px-2 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider hover:text-primary transition-colors">
                        <span class="menu-text">Reports</span>
                        <svg class="w-3 h-3 transition-transform" :class="activeGroup === 'reports' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeGroup === 'reports'" x-collapse class="space-y-1 mt-2">
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="menu-text text-sm font-medium">New Report</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="menu-text text-sm font-medium">All Reports</span>
                        </a>
                    </div>
                </div>

                @if(auth()->check() && auth()->user()->isOfficial())
                <!-- Alerts Group -->
                <div>
                    <button @click="activeGroup = activeGroup === 'alerts' ? null : 'alerts'"
                            class="w-full flex items-center justify-between px-2 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider hover:text-primary transition-colors">
                        <span class="menu-text">Alerts</span>
                        <svg class="w-3 h-3 transition-transform" :class="activeGroup === 'alerts' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeGroup === 'alerts'" x-collapse class="space-y-1 mt-2">
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="menu-text text-sm font-medium">Pending Alerts</span>
                            <span class="ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">3</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="menu-text text-sm font-medium">Alert History</span>
                        </a>
                    </div>
                </div>
                @endif

                <!-- Settings Group -->
                <div>
                    <button @click="activeGroup = activeGroup === 'settings' ? null : 'settings'"
                            class="w-full flex items-center justify-between px-2 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider hover:text-primary transition-colors">
                        <span class="menu-text">Settings</span>
                        <svg class="w-3 h-3 transition-transform" :class="activeGroup === 'settings' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeGroup === 'settings'" x-collapse class="space-y-1 mt-2">
                        <a href="#" class="sidebar-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="menu-text text-sm font-medium">Preferences</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Bottom Actions -->
            <div class="p-4 border-t border-gray-100 space-y-2">
                <!-- Theme Switcher -->
                <button @click="darkMode = !darkMode"
                        class="sidebar-item flex items-center space-x-3 w-full px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200">
                    <template x-if="!darkMode">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </template>
                    <template x-if="darkMode">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </template>
                    <span class="menu-text text-sm font-medium" x-text="darkMode ? 'Light Mode' : 'Dark Mode'"></span>
                </button>

                <!-- Notifications -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                            class="sidebar-item flex items-center space-x-3 w-full px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-light hover:text-primary transition duration-200 relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="menu-text text-sm font-medium">Notifications</span>
                        <span class="absolute top-1 left-7 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>

                    <div x-show="open" @click.away="open = false"
                         class="absolute bottom-full left-0 mb-2 w-80 bg-white rounded-lg shadow-lg border border-gray-100 z-50"
                         x-transition style="display: none;">
                        <div class="p-3 border-b border-gray-100">
                            <h3 class="font-semibold text-gray-900">Notifications</h3>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            <div class="p-3 hover:bg-gray-50 border-b border-gray-50">
                                <p class="text-sm text-gray-800">🔴 High risk alert in Amhara region</p>
                                <p class="text-xs text-gray-400 mt-1">2 minutes ago</p>
                            </div>
                            <div class="p-3 hover:bg-gray-50 border-b border-gray-50">
                                <p class="text-sm text-gray-800">🟡 Medium risk alert in Oromia</p>
                                <p class="text-xs text-gray-400 mt-1">1 hour ago</p>
                            </div>
                            <div class="p-3 hover:bg-gray-50">
                                <p class="text-sm text-gray-800">📊 Weekly report ready for review</p>
                                <p class="text-xs text-gray-400 mt-1">3 hours ago</p>
                            </div>
                        </div>
                        <div class="p-2 border-t border-gray-100 text-center">
                            <a href="#" class="text-xs text-primary hover:underline">View all notifications</a>
                        </div>
                    </div>
                </div>

                <!-- WORKING LOGOUT BUTTON - Bottom of Sidebar -->
                <form method="POST" action="{{ url('/logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                            class="sidebar-item flex items-center space-x-3 w-full px-4 py-2.5 rounded-lg text-red-600 hover:bg-red-50 transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="menu-text text-sm font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-gray-50" :class="darkMode ? 'bg-gray-900' : 'bg-gray-50'">
            <div class="py-8 px-6">
                @yield('content')
            </div>
        </main>

    </div>

    @livewireScripts
</body>
</html>
