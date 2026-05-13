@extends('layouts.app')

@section('title', 'Official Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Dashboard</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Overview</span>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Welcome back, {{ auth()->user()->name }}</h1>
        <p class="text-gray-500 mt-1 text-sm">Monitor and respond to disease outbreak alerts</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Pending Alerts</p>
                <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_pending'] ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">Requires action</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Verified</p>
                <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_verified'] ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">Actions taken</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Dismissed</p>
                <div class="w-8 h-8 bg-gray-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_dismissed'] ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">False alarms</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">High Risk</p>
                <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                    <span class="text-lg">🔴</span>
                </div>
            </div>
            <p class="text-2xl font-bold text-red-600">{{ $stats['high_risk'] ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">Urgent attention</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Response Rate</p>
                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900">
                @php
                    $total = ($stats['total_verified'] ?? 0) + ($stats['total_dismissed'] ?? 0);
                    $rate = $total > 0 ? round(($stats['total_verified'] / $total) * 100) : 0;
                @endphp
                {{ $rate }}%
            </p>
            <p class="text-xs text-gray-500 mt-1">Verification rate</p>
        </div>
    </div>

    <!-- Recent Alerts & Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Alerts -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30 flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Recent Alerts</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Latest pending alerts</p>
                </div>
                <a href="{{ route('official.alerts') }}" class="text-xs text-primary hover:underline">View all →</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentAlerts->where('status', 'pending') as $alert)
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <span class="text-xl">
                                @if($alert->risk_level == 'high') 🔴
                                @elseif($alert->risk_level == 'medium') 🟡
                                @else 🟢
                                @endif
                            </span>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $alert->disease }} - {{ $alert->location }}</p>
                                <p class="text-xs text-gray-500">{{ $alert->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <a href="{{ route('official.alerts.show', $alert->id) }}" class="text-xs text-primary hover:underline">Review →</a>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm text-gray-500">No pending alerts</p>
                    <p class="text-xs text-gray-400 mt-1">All clear! Great work.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Reports Activity -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Recent Reports</h2>
                <p class="text-xs text-gray-500 mt-0.5">Latest CHW submissions</p>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentReports as $report)
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $report->location }} Region</p>
                            <p class="text-xs text-gray-500">{{ $report->cases }} cases • {{ substr($report->symptom, 0, 50) }}...</p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $report->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-sm text-gray-500">No reports yet</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
