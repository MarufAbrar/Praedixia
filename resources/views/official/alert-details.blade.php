@extends('layouts.app')

@section('title', $alert->disease . ' Alert - ' . $alert->location)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center space-x-2 text-sm mb-6">
        <a href="{{ route('official.dashboard') }}" class="text-gray-400 hover:text-gray-600 transition">Dashboard</a>
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <a href="{{ route('official.alerts') }}" class="text-gray-400 hover:text-gray-600 transition">Alerts</a>
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <span class="text-gray-900 font-medium">Alert #{{ str_pad($alert->id, 4, '0', STR_PAD_LEFT) }}</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-wrap justify-between items-start gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-sm
                    @if($alert->risk_level == 'high') bg-red-50
                    @elseif($alert->risk_level == 'medium') bg-amber-50
                    @else bg-emerald-50 @endif">
                    <svg class="w-7 h-7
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
                <div>
                    <div class="flex items-center space-x-3 flex-wrap gap-y-2">
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $alert->disease }} Outbreak Risk</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($alert->status == 'pending') bg-amber-100 text-amber-800
                            @elseif($alert->status == 'verified') bg-emerald-100 text-emerald-800
                            @else bg-gray-100 text-gray-800 @endif">
                            <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                @if($alert->status == 'pending') bg-amber-500
                                @elseif($alert->status == 'verified') bg-emerald-500
                                @else bg-gray-500 @endif"></span>
                            {{ ucfirst($alert->status) }}
                        </span>
                    </div>
                    <div class="flex items-center space-x-4 mt-1 flex-wrap gap-y-2">
                        <div class="flex items-center space-x-1.5 text-sm text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>{{ $alert->location }} Region</span>
                        </div>
                        <div class="flex items-center space-x-1.5 text-sm text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Generated {{ $alert->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($alert->status == 'pending')
            <div class="flex space-x-3">
                <form method="POST" action="{{ route('official.alerts.verify', $alert->id) }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Verify Alert
                    </button>
                </form>
                <form method="POST" action="{{ route('official.alerts.dismiss', $alert->id) }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-all duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Dismiss
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    <!-- AI Analysis Card -->
    <div class="bg-gradient-to-r from-primary/5 to-primary/10 rounded-2xl border border-primary/20 p-6 mb-8">
        <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-primary/20 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <div class="flex items-center space-x-2 mb-1">
                    <span class="text-xs font-semibold text-primary uppercase tracking-wider">AI Risk Analysis</span>
                    <span class="text-xs text-gray-400">•</span>
                    <span class="text-xs text-gray-500">Powered by Praedixia Intelligence</span>
                </div>
                <p class="text-gray-700 leading-relaxed">{{ $alert->ai_reasoning ?? 'Based on the available data, this alert was generated by our risk detection engine. Please review the supporting evidence.' }}</p>
            </div>
        </div>
    </div>

    <!-- Two Column Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Triggering Reports -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-semibold text-gray-900">Triggering Reports</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Community health worker submissions</p>
                        </div>
                        <div class="flex items-center space-x-1 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <span>{{ $triggeringReports->count() }} reports</span>
                        </div>
                    </div>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($triggeringReports as $report)
                    <div class="p-5 hover:bg-gray-50/50 transition-colors duration-150 group">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <div class="w-2 h-2 bg-primary rounded-full"></div>
                                    <p class="text-sm font-medium text-gray-900">Report #{{ str_pad($report->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    <span class="text-xs text-gray-400">{{ $report->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="flex flex-wrap gap-2 mb-2">
                                    @foreach(explode(', ', $report->symptom) as $symptom)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-gray-100 text-gray-700">
                                            {{ ucfirst($symptom) }}
                                        </span>
                                    @endforeach
                                </div>
                                <div class="flex items-center space-x-4 text-xs text-gray-500">
                                    <span class="flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span>{{ $report->cases }} cases</span>
                                    </span>
                                    <span class="flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        <span>{{ $report->chw_name }}</span>
                                    </span>
                                </div>
                                @if($report->notes)
                                    <p class="text-xs text-gray-400 mt-2 italic">“{{ Str::limit($report->notes, 100) }}”</p>
                                @endif
                            </div>
                            <a href="{{ route('chw.reports.show', $report->id) }}" target="_blank" class="text-gray-400 hover:text-primary transition opacity-0 group-hover:opacity-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">No triggering reports found</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Reports -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-semibold text-gray-900">Recent Reports in {{ $alert->location }}</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Last 7 days of surveillance data</p>
                        </div>
                        <div class="text-xs text-gray-400">{{ $recentReports->count() }} reports</div>
                    </div>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($recentReports as $report)
                    <div class="p-4 hover:bg-gray-50/50 transition-colors duration-150">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-100">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ ucfirst(strtok($report->symptom, ',')) }}</p>
                                    <div class="flex items-center space-x-2 text-xs text-gray-500">
                                        <span>{{ $report->cases }} cases</span>
                                        <span>•</span>
                                        <span>{{ $report->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-xs text-gray-400">
                                @if($report->created_at->isToday())
                                    <span class="text-emerald-600">Today</span>
                                @else
                                    {{ $report->created_at->format('M d') }}
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center">
                        <p class="text-sm text-gray-500">No recent reports from this location</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Risk Score -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Risk Assessment</h2>
                </div>
                <div class="p-6">
                    <div class="text-center mb-4">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full mb-3
                            @if($alert->risk_level == 'high') bg-red-50
                            @elseif($alert->risk_level == 'medium') bg-amber-50
                            @else bg-emerald-50 @endif">
                            <svg class="w-9 h-9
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
                        <p class="text-lg font-bold text-gray-900 capitalize">{{ $alert->risk_level }} Risk</p>
                        <p class="text-xs text-gray-500 mt-1">Confidence: {{ $alert->risk_level == 'high' ? '92' : ($alert->risk_level == 'medium' ? '76' : '58') }}%</p>
                    </div>
                    <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden mb-2">
                        <div class="h-full rounded-full
                            @if($alert->risk_level == 'high') bg-red-500 w-[92%]
                            @elseif($alert->risk_level == 'medium') bg-amber-500 w-[76%]
                            @else bg-emerald-500 w-[58%] @endif">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Climate Data -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Environmental Context</h2>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                                </svg>
                            </div>
                            <span class="text-sm text-gray-600">Rainfall</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ $climateData->rainfall ?? 'N/A' }} mm</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <span class="text-sm text-gray-600">Temperature</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ $climateData->temperature ?? 'N/A' }} °C</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <span class="text-sm text-gray-600">Flooding Risk</span>
                        </div>
                        <span class="text-sm font-semibold {{ $climateData->flooding ? 'text-red-600' : 'text-emerald-600' }}">
                            {{ $climateData->flooding ? 'Elevated' : 'Normal' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Recommended Actions -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Recommended Actions</h2>
                </div>
                <div class="p-5 space-y-3">
                    <div class="flex items-start space-x-3 p-2 hover:bg-gray-50 rounded-lg transition">
                        <div class="w-5 h-5 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-700">Deploy rapid response team</span>
                    </div>
                    <div class="flex items-start space-x-3 p-2 hover:bg-gray-50 rounded-lg transition">
                        <div class="w-5 h-5 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-700">Alert nearby health facilities</span>
                    </div>
                    <div class="flex items-start space-x-3 p-2 hover:bg-gray-50 rounded-lg transition">
                        <div class="w-5 h-5 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-700">Pre-position medical supplies</span>
                    </div>
                    <div class="flex items-start space-x-3 p-2 hover:bg-gray-50 rounded-lg transition">
                        <div class="w-5 h-5 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-700">Activate community health workers</span>
                    </div>
                </div>
            </div>

            <!-- Verification Info -->
            @if($alert->verified_by)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Verification</h2>
                </div>
                <div class="p-5 space-y-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-emerald-50 rounded-full flex items-center justify-center">
                            <span class="text-sm font-semibold text-emerald-600">{{ substr($alert->verifier->name ?? 'U', 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $alert->verifier->name ?? 'Unknown' }}</p>
                            <p class="text-xs text-gray-500">Verified on {{ $alert->verified_at ? $alert->verified_at->format('M d, Y \a\t g:i A') : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
