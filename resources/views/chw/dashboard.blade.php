@extends('layouts.app')

@section('title', 'CHW Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-primary to-primary-dark rounded-2xl shadow-lg p-6 text-white">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold mb-1">Welcome back, {{ auth()->user()->name }}</h1>
                <p class="text-white/80 text-sm">Here's your community health snapshot for today</p>
            </div>
            <div class="bg-white/20 rounded-full px-3 py-1 text-sm">
                {{ now()->format('l, F j, Y') }}
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 rounded-lg p-4 flex items-start space-x-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="flex-1">
                <p class="text-emerald-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <!-- Total Reports -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-gray-800">24</span>
            </div>
            <p class="text-sm text-gray-500 font-medium">Total Reports</p>
            <p class="text-xs text-green-600 mt-1">↑ 12% this month</p>
        </div>

        <!-- Active Alerts -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-gray-800">3</span>
            </div>
            <p class="text-sm text-gray-500 font-medium">Active Alerts</p>
            <p class="text-xs text-amber-600 mt-1">⚠️ Requires attention</p>
        </div>

        <!-- Communities -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-gray-800">5</span>
            </div>
            <p class="text-sm text-gray-500 font-medium">Communities Covered</p>
            <p class="text-xs text-gray-500 mt-1">4 regions, 12 kebeles</p>
        </div>

        <!-- Response Rate -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-gray-800">94%</span>
            </div>
            <p class="text-sm text-gray-500 font-medium">Response Rate</p>
            <p class="text-xs text-green-600 mt-1">↑ 5% from last month</p>
        </div>
    </div>

    <!-- Quick Actions & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Quick Actions Card -->
        <div class="lg:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">Quick Actions</h2>
                <p class="text-xs text-gray-500 mt-0.5">Submit reports and manage your work</p>
            </div>
            <div class="p-5 space-y-3">
                <a href="{{ route('reports.create') }}"
                   class="flex items-center justify-between p-3 bg-primary/5 rounded-xl hover:bg-primary/10 transition group">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">New Report</p>
                            <p class="text-xs text-gray-500">Submit symptom data</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-primary transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>

                <a href="#" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition group">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">View Reports</p>
                            <p class="text-xs text-gray-500">History of your submissions</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>

                <a href="#" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition group">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">Training Resources</p>
                            <p class="text-xs text-gray-500">Guidelines and protocols</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-gray-800">Recent Reports</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Your latest submissions</p>
                </div>
                <a href="#" class="text-xs text-primary hover:underline">View all →</a>
            </div>
            <div class="divide-y divide-gray-100">
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div>
                                <p class="font-medium text-gray-800">Amhara Region - Diarrhea</p>
                                <p class="text-xs text-gray-500">5 cases • Reported 2 hours ago</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-400">Pending review</span>
                    </div>
                </div>
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div>
                                <p class="font-medium text-gray-800">Oromia Region - Fever</p>
                                <p class="text-xs text-gray-500">3 cases • Reported yesterday</p>
                            </div>
                        </div>
                        <span class="text-xs text-green-600">Reviewed</span>
                    </div>
                </div>
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-amber-500 rounded-full"></div>
                            <div>
                                <p class="font-medium text-gray-800">SNNPR Region - Vomiting</p>
                                <p class="text-xs text-gray-500">8 cases • Reported 2 days ago</p>
                            </div>
                        </div>
                        <span class="text-xs text-amber-600">Alert triggered</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Disease Trends Preview -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Disease Trends in Your Area</h2>
            <p class="text-xs text-gray-500 mt-0.5">Last 30 days monitoring</p>
        </div>
        <div class="p-5">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-800">12</div>
                    <p class="text-xs text-gray-500 mt-1">Diarrhea</p>
                    <div class="mt-1 h-1 bg-red-100 rounded-full overflow-hidden">
                        <div class="h-full bg-red-500 rounded-full" style="width: 60%"></div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-800">8</div>
                    <p class="text-xs text-gray-500 mt-1">Fever</p>
                    <div class="mt-1 h-1 bg-orange-100 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-500 rounded-full" style="width: 40%"></div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-800">5</div>
                    <p class="text-xs text-gray-500 mt-1">Vomiting</p>
                    <div class="mt-1 h-1 bg-yellow-100 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-500 rounded-full" style="width: 25%"></div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-800">3</div>
                    <p class="text-xs text-gray-500 mt-1">Rash</p>
                    <div class="mt-1 h-1 bg-green-100 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full" style="width: 15%"></div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-800">2</div>
                    <p class="text-xs text-gray-500 mt-1">Cough</p>
                    <div class="mt-1 h-1 bg-blue-100 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full" style="width: 10%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
