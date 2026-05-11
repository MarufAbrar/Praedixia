<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praedixia - Early Disease Warning System</title>
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        /* Custom styles for #ff5757 primary color */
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
        .ring-primary {
            --tw-ring-color: #ff5757;
        }
    </style>
</head>
<body class="bg-white">
    <div class="min-h-screen">

        <!-- Navigation Bar -->
        <nav class="bg-white shadow-sm border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <h1 class="text-2xl font-bold text-primary">Praedixia</h1>
                    </div>
                    <div>
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-primary border border-primary rounded-md hover:bg-primary hover:text-white transition duration-200">
                            Login
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
                <div class="text-center">
                    <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                        Predict. <span class="text-primary">Prevent.</span> Protect.
                    </h1>
                    <p class="mt-4 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-6 md:text-xl md:max-w-3xl">
                        Praedixia is an AI-powered early warning system that predicts disease outbreaks
                        before they spread in vulnerable communities across Ethiopia and beyond.
                    </p>
                    <div class="mt-8 max-w-md mx-auto sm:flex sm:justify-center md:mt-10">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-primary-dark transition duration-200 shadow-sm">
                            Launch Demo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Problem Statement -->
        <div class="bg-gray-50 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-extrabold text-gray-900">The Problem</h2>
                    <p class="mt-4 text-xl text-gray-500 max-w-3xl mx-auto">
                        Disease outbreaks are detected too late — after children fall sick and people start dying.
                    </p>
                </div>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 text-center">
                        <div class="text-3xl mb-3">⏰</div>
                        <h3 class="font-semibold text-gray-900">Reactive Systems</h3>
                        <p class="mt-2 text-gray-500 text-sm">Health systems wait for hospital cases instead of preventing outbreaks</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 text-center">
                        <div class="text-3xl mb-3">📱</div>
                        <h3 class="font-semibold text-gray-900">Siloed Data</h3>
                        <p class="mt-2 text-gray-500 text-sm">CHW reports never connect with climate data that triggers disease spread</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 text-center">
                        <div class="text-3xl mb-3">🌍</div>
                        <h3 class="font-semibold text-gray-900">Vulnerable Communities</h3>
                        <p class="mt-2 text-gray-500 text-sm">Rural areas like Ethiopia lack early warning infrastructure</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Solution / How It Works -->
        <div class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-extrabold text-gray-900">How Praedixia Works</h2>
                    <p class="mt-4 text-xl text-gray-500 max-w-3xl mx-auto">
                        From community reporting to early action — in hours, not weeks.
                    </p>
                </div>
                <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-3">
                    <!-- Step 1 -->
                    <div class="bg-gray-50 rounded-xl p-8 text-center border border-gray-100">
                        <div class="w-12 h-12 bg-primary bg-opacity-10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-xl font-bold text-primary">1</span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">CHW Reports</h3>
                        <p class="mt-3 text-gray-500">
                            Community Health Workers report symptoms via SMS or simple web form — no smartphone required
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-gray-50 rounded-xl p-8 text-center border border-gray-100">
                        <div class="w-12 h-12 bg-primary bg-opacity-10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-xl font-bold text-primary">2</span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">AI + Climate Data</h3>
                        <p class="mt-3 text-gray-500">
                            Our engine combines CHW reports with real-time rainfall, temperature, and flooding data
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="bg-gray-50 rounded-xl p-8 text-center border border-gray-100">
                        <div class="w-12 h-12 bg-primary bg-opacity-10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-xl font-bold text-primary">3</span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">Early Alerts</h3>
                        <p class="mt-3 text-gray-500">
                            Health officials receive verified alerts and deploy response teams before outbreaks spread
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Diseases We Monitor -->
        <div class="bg-gray-50 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-extrabold text-gray-900">Diseases We Monitor</h2>
                    <p class="mt-4 text-gray-500 max-w-2xl mx-auto">
                        Our AI detects early warning signs for the most dangerous outbreak-prone diseases
                    </p>
                </div>
                <div class="flex flex-wrap justify-center gap-4">
                    <span class="px-4 py-2 bg-white rounded-full text-sm font-medium text-gray-700 shadow-sm">Malaria</span>
                    <span class="px-4 py-2 bg-white rounded-full text-sm font-medium text-gray-700 shadow-sm">Cholera</span>
                    <span class="px-4 py-2 bg-white rounded-full text-sm font-medium text-gray-700 shadow-sm">Dengue</span>
                    <span class="px-4 py-2 bg-white rounded-full text-sm font-medium text-gray-700 shadow-sm">Yellow Fever</span>
                    <span class="px-4 py-2 bg-white rounded-full text-sm font-medium text-gray-700 shadow-sm">Meningitis</span>
                </div>
            </div>
        </div>

        <!-- Demo Access Section -->
        <div class="bg-white py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-gray-50 rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-primary bg-opacity-10 rounded-full mb-4">
                        <span class="text-2xl">🔐</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Try the Demo</h3>
                    <p class="mt-2 text-gray-500">Experience how Praedixia helps health officials respond faster</p>

                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 max-w-lg mx-auto">
                        <div class="bg-white rounded-lg p-4 border border-gray-200">
                            <p class="font-semibold text-primary">👩‍⚕️ CHW Access</p>
                            <p class="text-sm text-gray-600 mt-1">chw@praedixia.com</p>
                            <p class="text-sm text-gray-600">password</p>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-gray-200">
                            <p class="font-semibold text-primary">👨‍💼 Official Access</p>
                            <p class="text-sm text-gray-600 mt-1">official@praedixia.com</p>
                            <p class="text-sm text-gray-600">password</p>
                        </div>
                    </div>

                    <a href="{{ route('login') }}" class="mt-6 inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-primary-dark transition duration-200 shadow-sm">
                        Login to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-100 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-gray-400 text-sm">Praedixia — AI-powered early warning for disease outbreaks</p>
                <p class="text-gray-300 text-xs mt-2">Protecting vulnerable communities with prevention, not reaction</p>
            </div>
        </footer>
    </div>
    @livewireScripts
</body>
</html>
