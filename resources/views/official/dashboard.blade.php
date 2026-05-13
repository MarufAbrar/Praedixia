@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Welcome Section with Gradient -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary/10 via-primary/5 to-transparent rounded-2xl p-8">
        <div class="relative z-10">
            <div class="flex items-center space-x-2 text-sm text-primary/70 mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>Overview</span>
                <span>/</span>
                <span class="text-gray-900 font-medium">Dashboard</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Welcome back, <span class="text-primary">{{ auth()->user()->name }}</span></h1>
            <p class="text-gray-500 mt-2 max-w-2xl">Monitor disease outbreaks, review AI-generated alerts, and coordinate response efforts across all regions.</p>
        </div>
        <!-- Decorative elements -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-1/2 w-48 h-48 bg-primary/5 rounded-full blur-2xl"></div>
    </div>

    <!-- Key Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="group bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex items-center space-x-1">
                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">+12%</span>
                </div>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Pending Alerts</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_pending'] ?? 0 }}</p>
                <div class="mt-3 h-1 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-amber-500 rounded-full transition-all duration-500" style="width: min({{ ($stats['total_pending'] / max(($stats['total_pending'] + $stats['total_verified'] + $stats['total_dismissed']), 1)) * 100 }}%, 100%)"></div>
                </div>
            </div>
        </div>

        <div class="group bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Verified</span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Verified Alerts</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_verified'] ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-2">Response actions completed</p>
            </div>
        </div>

        <div class="group bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-0.5 rounded-full">Critical</span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">High Risk Alerts</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['high_risk'] ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-2">Requires immediate attention</p>
            </div>
        </div>

        <div class="group bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Efficiency</span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Response Rate</p>
                <p class="text-3xl font-bold text-gray-900">
                    @php
                        $total = ($stats['total_verified'] ?? 0) + ($stats['total_dismissed'] ?? 0);
                        $rate = $total > 0 ? round(($stats['total_verified'] / $total) * 100) : 0;
                    @endphp
                    {{ $rate }}%
                </p>
                <div class="mt-3 h-1 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-500 rounded-full transition-all duration-500" style="width: {{ $rate }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Alerts (2 columns) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Recent Alerts</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Latest pending alerts requiring your review</p>
                </div>
                <a href="{{ route('official.alerts') }}" class="text-sm text-primary hover:text-primary-dark font-medium flex items-center group transition">
                    View all
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentAlerts->where('status', 'pending')->take(5) as $alert)
                <div class="p-5 hover:bg-gray-50/50 transition-all duration-200 group">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 flex-1">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center
                                @if($alert->risk_level == 'high') bg-red-50
                                @elseif($alert->risk_level == 'medium') bg-amber-50
                                @else bg-emerald-50 @endif">
                                <svg class="w-5 h-5
                                    @if($alert->risk_level == 'high') text-red-600
                                    @elseif($alert->risk_level == 'medium') text-amber-600
                                    @else text-emerald-600 @endif"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if($alert->risk_level == 'high')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    @elseif($alert->risk_level == 'medium')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    @endif
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm font-semibold text-gray-900">{{ $alert->disease }}</span>
                                    <span class="text-xs text-gray-400">•</span>
                                    <span class="text-xs text-gray-500">{{ $alert->location }} Region</span>
                                </div>
                                <div class="flex items-center space-x-2 mt-1">
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium
                                        @if($alert->risk_level == 'high') bg-red-50 text-red-700
                                        @elseif($alert->risk_level == 'medium') bg-amber-50 text-amber-700
                                        @else bg-emerald-50 text-emerald-700 @endif">
                                        {{ ucfirst($alert->risk_level) }} risk
                                    </span>
                                    <span class="text-xs text-gray-400">{{ $alert->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('official.alerts.show', $alert->id) }}"
                           class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-primary hover:bg-primary/10 rounded-lg transition-all duration-200">
                            Review
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                @empty
                <div class="p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-base font-medium text-gray-900">No pending alerts</p>
                    <p class="text-sm text-gray-500 mt-1">All clear! Your regions are currently stable.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Activity Feed (1 column) -->
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">Activity Feed</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Latest CHW submissions</p>
                    </div>
                </div>
            </div>
            <div class="divide-y divide-gray-100 max-h-[600px] overflow-y-auto">
                @forelse($recentReports->take(10) as $report)
                <div class="p-4 hover:bg-gray-50/50 transition-all duration-200">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-full bg-primary/5 flex items-center justify-center flex-shrink-0">
                            <span class="text-xs font-medium text-primary">{{ substr($report->chw_name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">
                                <span class="text-primary">{{ $report->chw_name }}</span> submitted a report
                            </p>
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="text-xs font-medium text-gray-700">{{ $report->location }}</span>
                                <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                <span class="text-xs text-gray-500">{{ $report->cases }} cases</span>
                                <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                <span class="text-xs text-gray-500">{{ ucfirst(strtok($report->symptom, ',')) }}</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1.5">{{ $report->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center">
                    <p class="text-sm text-gray-500">No recent activity</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions & Risk Summary Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center space-x-2 mb-4">
                <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-gray-900">Quick Actions</h2>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('official.alerts') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-primary/5 transition-all duration-200 group">
                    <span class="text-sm font-medium text-gray-700 group-hover:text-primary">View All Alerts</span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-primary group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-primary/5 transition-all duration-200 group">
                    <span class="text-sm font-medium text-gray-700 group-hover:text-primary">Generate Report</span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-primary group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-primary/5 transition-all duration-200 group">
                    <span class="text-sm font-medium text-gray-700 group-hover:text-primary">View Analytics</span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-primary group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-primary/5 transition-all duration-200 group">
                    <span class="text-sm font-medium text-gray-700 group-hover:text-primary">Export Data</span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-primary group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Risk Distribution Summary -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center space-x-2 mb-4">
                <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-gray-900">Risk Distribution</h2>
            </div>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">High Risk</span>
                        <span class="font-semibold text-gray-900">{{ $stats['high_risk'] ?? 0 }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-red-500 to-red-600 rounded-full transition-all duration-500" style="width: {{ $stats['total_pending'] > 0 ? (($stats['high_risk'] ?? 0) / $stats['total_pending']) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Medium Risk</span>
                        <span class="font-semibold text-gray-900">{{ $stats['medium_risk'] ?? 0 }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-amber-500 to-amber-600 rounded-full transition-all duration-500" style="width: {{ $stats['total_pending'] > 0 ? (($stats['medium_risk'] ?? 0) / $stats['total_pending']) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Low Risk</span>
                        <span class="font-semibold text-gray-900">{{ $stats['low_risk'] ?? 0 }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-full transition-all duration-500" style="width: {{ $stats['total_pending'] > 0 ? (($stats['low_risk'] ?? 0) / $stats['total_pending']) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Total Active Alerts</span>
                    <span class="font-semibold text-gray-900">{{ $stats['total_pending'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
