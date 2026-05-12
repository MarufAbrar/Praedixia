@extends('layouts.app')

@section('title', 'Official Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Welcome Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-600 mt-1">Monitor and respond to potential outbreak alerts.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pending Alerts</p>
                    <p class="text-2xl font-bold text-red-600">3</p>
                </div>
                <div class="w-12 h-12 bg-red-50 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Verified This Week</p>
                    <p class="text-2xl font-bold text-green-600">7</p>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Reports</p>
                    <p class="text-2xl font-bold text-gray-900">124</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Response Rate</p>
                    <p class="text-2xl font-bold text-gray-900">94%</p>
                </div>
                <div class="w-12 h-12 bg-purple-50 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Alerts Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900">Active Alerts</h2>
        </div>
        <div class="divide-y divide-gray-100">
            <!-- Alert 1 -->
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div class="flex items-center space-x-4">
                    <div class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></div>
                    <div>
                        <p class="font-medium text-gray-900">High Risk - Cholera</p>
                        <p class="text-sm text-gray-500">Amhara Region • 2 hours ago</p>
                    </div>
                </div>
                <a href="#" class="px-3 py-1 text-sm text-primary hover:bg-primary-light rounded-lg transition">
                    Review →
                </a>
            </div>

            <!-- Alert 2 -->
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div class="flex items-center space-x-4">
                    <div class="w-2 h-2 bg-yellow-600 rounded-full animate-pulse"></div>
                    <div>
                        <p class="font-medium text-gray-900">Medium Risk - Malaria</p>
                        <p class="text-sm text-gray-500">Oromia Region • 5 hours ago</p>
                    </div>
                </div>
                <a href="#" class="px-3 py-1 text-sm text-primary hover:bg-primary-light rounded-lg transition">
                    Review →
                </a>
            </div>

            <!-- Alert 3 -->
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div class="flex items-center space-x-4">
                    <div class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></div>
                    <div>
                        <p class="font-medium text-gray-900">High Risk - Dengue</p>
                        <p class="text-sm text-gray-500">SNNPR Region • 1 day ago</p>
                    </div>
                </div>
                <a href="#" class="px-3 py-1 text-sm text-primary hover:bg-primary-light rounded-lg transition">
                    Review →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
