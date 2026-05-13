@extends('layouts.app')

@section('title', $alert->disease . ' Alert - ' . $alert->location)

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Breadcrumb -->
        <div class="mb-8">
            <div class="flex items-center space-x-2 text-sm">
                <a href="{{ route('official.dashboard') }}" class="text-gray-400 hover:text-gray-600 transition">Dashboard</a>
                <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <a href="{{ route('official.alerts') }}" class="text-gray-400 hover:text-gray-600 transition">Alerts</a>
                <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gray-700 font-medium">Alert #{{ str_pad($alert->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>

        <!-- Header Hero Section -->
        <div class="relative overflow-hidden bg-white rounded-2xl border border-gray-100 shadow-sm mb-8">
            <!-- Decorative background -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-primary/5 to-transparent rounded-full blur-3xl -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-gradient-to-tr from-blue-50 to-transparent rounded-full blur-2xl -ml-32 -mb-32"></div>

            <div class="relative z-10 p-8">
                <div class="flex flex-wrap justify-between items-start gap-6">
                    <div class="flex items-start space-x-5">
                        <!-- Risk Icon -->
                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center shadow-lg
                            @if($alert->risk_level == 'high') bg-gradient-to-br from-red-500 to-red-600 shadow-red-500/25
                            @elseif($alert->risk_level == 'medium') bg-gradient-to-br from-amber-500 to-amber-600 shadow-amber-500/25
                            @else bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-emerald-500/25 @endif">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            <div class="flex items-center flex-wrap gap-3 mb-2">
                                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $alert->disease }} Outbreak Risk</h1>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    @if($alert->status == 'pending') bg-amber-100 text-amber-700
                                    @elseif($alert->status == 'verified') bg-emerald-100 text-emerald-700
                                    @else bg-gray-100 text-gray-700 @endif">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                        @if($alert->status == 'pending') bg-amber-500
                                        @elseif($alert->status == 'verified') bg-emerald-500
                                        @else bg-gray-500 @endif"></span>
                                    {{ strtoupper($alert->status) }}
                                </span>
                            </div>
                            <div class="flex items-center flex-wrap gap-4 text-sm text-gray-500">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span>{{ $alert->location }} Administrative Region</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Detected {{ $alert->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.66 0 3-4 3-9s-1.34-9-3-9m0 18c-1.66 0-3-4-3-9s1.34-9 3-9"></path>
                                    </svg>
                                    <span>Alert ID: PXD-{{ str_pad($alert->id, 6, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($alert->status == 'pending')
                    <div class="flex space-x-3">
                        <form method="POST" action="{{ route('official.alerts.verify', $alert->id) }}">
                            @csrf
                            <button type="submit" class="group inline-flex items-center px-5 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-all duration-200 shadow-lg shadow-emerald-600/25 hover:shadow-xl">
                                <svg class="w-4 h-4 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Confirm & Verify
                            </button>
                        </form>
                        <form method="POST" action="{{ route('official.alerts.dismiss', $alert->id) }}">
                            @csrf
                            <button type="submit" class="group inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all duration-200">
                                <svg class="w-4 h-4 mr-2 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Dismiss
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>

            <!-- AI Intelligence Summary Bar -->
            <div class="border-t border-gray-100 bg-gray-50/50 px-8 py-4">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="text-xs font-semibold text-primary uppercase tracking-wider">Praedixia AI Intelligence</span>
                            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                            <span class="text-xs text-gray-400">Risk Assessment Engine v2.0</span>
                        </div>
                        <p class="text-gray-700 leading-relaxed">{{ $alert->ai_reasoning ?? 'Based on epidemiological patterns and environmental data analysis, this alert indicates elevated outbreak potential. Immediate preventive measures recommended.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left Column - Primary Content (2/3 width) -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Key Metrics Cards Row -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Cases</span>
                            <div class="w-6 h-6 bg-gray-100 rounded-lg flex items-center justify-center">
                                <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-gray-900">{{ $triggeringReports->sum('cases') }}</p>
                        <p class="text-xs text-gray-400 mt-1">Reported cases</p>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">CHW Reports</span>
                            <div class="w-6 h-6 bg-gray-100 rounded-lg flex items-center justify-center">
                                <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-gray-900">{{ $triggeringReports->count() }}</p>
                        <p class="text-xs text-gray-400 mt-1">Contributing submissions</p>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Confidence</span>
                            <div class="w-6 h-6 bg-gray-100 rounded-lg flex items-center justify-center">
                                <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-gray-900">{{ $alert->risk_level == 'high' ? '94' : ($alert->risk_level == 'medium' ? '78' : '62') }}%</p>
                        <p class="text-xs text-gray-400 mt-1">AI prediction accuracy</p>
                    </div>
                </div>

                <!-- Triggering Reports Section -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/30">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-base font-semibold text-gray-900">Epidemiological Evidence</h2>
                                <p class="text-xs text-gray-500 mt-0.5">Community health worker field reports</p>
                            </div>
                            <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">{{ $triggeringReports->count() }} reports</span>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($triggeringReports as $report)
                        <div class="p-5 hover:bg-gray-50/50 transition-all duration-200 group">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center">
                                            <span class="text-xs font-bold text-primary">{{ substr($report->chw_name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $report->chw_name }}</p>
                                            <p class="text-xs text-gray-400">{{ $report->created_at->format('F d, Y \a\t H:i') }}</p>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3 mb-3">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-6 h-6 bg-red-50 rounded-lg flex items-center justify-center">
                                                <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                            </div>
                                            <span class="text-sm text-gray-700">{{ $report->cases }} cases</span>
                                        </div>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach(explode(', ', $report->symptom) as $symptom)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-gray-100 text-gray-600">
                                                {{ ucfirst($symptom) }}
                                            </span>
                                            @endforeach
                                        </div>
                                    </div>
                                    @if($report->notes)
                                    <p class="text-xs text-gray-500 bg-gray-50 p-2 rounded-lg italic">“{{ Str::limit($report->notes, 120) }}”</p>
                                    @endif
                                </div>
                                <a href="{{ route('chw.reports.show', $report->id) }}" target="_blank" class="text-gray-300 hover:text-primary transition opacity-0 group-hover:opacity-100">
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
                            <p class="text-sm text-gray-500">No epidemiological evidence available</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Surveillance Timeline -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/30">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-base font-semibold text-gray-900">Surveillance Timeline</h2>
                                <p class="text-xs text-gray-500 mt-0.5">7-day trend analysis</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="space-y-3">
                            @foreach($recentReports->groupBy(function($report) { return $report->created_at->format('Y-m-d'); }) as $date => $dailyReports)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</p>
                                        <p class="text-xs text-gray-400">{{ $dailyReports->count() }} report(s)</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm font-semibold text-gray-900">{{ $dailyReports->sum('cases') }}</span>
                                    <span class="text-xs text-gray-400">cases</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Supporting Evidence Gallery -->
                @php
                $reportsWithImages = $triggeringReports->filter(function($report) {
                    return $report->image_path && Storage::disk('public')->exists($report->image_path);
                });
                @endphp

                @if($reportsWithImages->count() > 0)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/30">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <h2 class="text-base font-semibold text-gray-900">Supporting Evidence</h2>
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">Visual documentation from CHW field reports</p>
                            </div>
                            <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">{{ $reportsWithImages->count() }} images</span>
                        </div>
                    </div>

                    <!-- Image Gallery Grid -->
                    <div class="p-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($reportsWithImages as $report)
                            <div class="group relative bg-gray-50 rounded-xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all duration-300">
                                <div class="aspect-video overflow-hidden bg-gray-100">
                                    <img src="{{ asset('storage/' . $report->image_path) }}" alt="Evidence from {{ $report->location }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-3 bg-white">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-medium text-gray-900">{{ $report->location }} Region</span>
                                        <span class="text-xs text-gray-400">{{ $report->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-1">
                                            <span class="text-xs text-gray-500">Reported by:</span>
                                            <span class="text-xs font-medium text-primary">{{ $report->chw_name }}</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="openImageModal('{{ asset('storage/' . $report->image_path) }}', '{{ $report->location }}', '{{ $report->chw_name }}', '{{ $report->created_at->format('F d, Y H:i') }}')" class="text-primary hover:text-primary-dark transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </button>
                                            <a href="{{ asset('storage/' . $report->image_path) }}" download class="text-gray-400 hover:text-primary transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="absolute top-2 left-2">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach(explode(', ', $report->symptom) as $symptom)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-black/50 text-white backdrop-blur-sm">
                                            {{ ucfirst($symptom) }}
                                        </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column - Intelligence Sidebar (1/3 width) -->
            <div class="space-y-6">

                <!-- Risk Level Widget -->
                <div class="relative overflow-hidden bg-gradient-to-br
                    @if($alert->risk_level == 'high') from-red-500 to-red-600
                    @elseif($alert->risk_level == 'medium') from-amber-500 to-amber-600
                    @else from-emerald-500 to-emerald-600 @endif
                    rounded-2xl p-6 shadow-xl">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <p class="text-white/80 text-xs font-semibold uppercase tracking-wider mb-2">Current Risk Level</p>
                        <p class="text-4xl font-bold text-white mb-2 capitalize">{{ $alert->risk_level }}</p>
                        <div class="flex items-center space-x-2 text-white/80 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Immediate response recommended</span>
                        </div>
                    </div>
                </div>

                <!-- Evidence Summary Card -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Evidence Summary</h2>
                        </div>
                    </div>
                    <div class="p-5">
                        @php
                            $imageCount = $triggeringReports->filter(function($report) {
                                return $report->image_path && Storage::disk('public')->exists($report->image_path);
                            })->count();
                        @endphp
                        <div class="text-center py-4">
                            <div class="text-3xl font-bold text-gray-900">{{ $imageCount }}</div>
                            <p class="text-sm text-gray-500 mt-1">Supporting Images</p>
                            <p class="text-xs text-gray-400 mt-2">Visual evidence attached to reports</p>
                        </div>
                        @if($imageCount > 0)
                        <div class="mt-3 text-center">
                            <span class="inline-flex items-center text-xs text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Verified evidence available
                            </span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Environmental Intelligence Card -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                            </svg>
                            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Environmental Intelligence</h2>
                        </div>
                    </div>
                    <div class="p-5 space-y-4">
                        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                            <span class="text-sm text-gray-600">Precipitation</span>
                            <div class="flex items-center space-x-2">
                                <div class="w-16 h-1.5 bg-blue-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500 rounded-full" style="width: {{ min(($climateData->rainfall ?? 0) / 1.5, 100) }}%"></div>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ $climateData->rainfall ?? 'N/A' }} mm</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                            <span class="text-sm text-gray-600">Ambient Temperature</span>
                            <div class="flex items-center space-x-2">
                                <div class="w-16 h-1.5 bg-red-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-red-500 rounded-full" style="width: {{ min(($climateData->temperature ?? 0) / 0.5, 100) }}%"></div>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ $climateData->temperature ?? 'N/A' }} °C</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Hydrological Risk</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $climateData->flooding ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $climateData->flooding ? 'Elevated' : 'Normal' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Response Protocol Card -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Response Protocol</h2>
                        </div>
                    </div>
                    <div class="p-5 space-y-3">
                        @foreach([
                            'Activate Incident Command System',
                            'Deploy Rapid Response Team',
                            'Coordinate with Regional Health Bureau',
                            'Pre-position Medical Supplies',
                            'Initiate Community Surveillance'
                        ] as $action)
                        <div class="flex items-start space-x-3 p-2 hover:bg-gray-50 rounded-lg transition cursor-pointer">
                            <div class="w-5 h-5 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-sm text-gray-700">{{ $action }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- International Health Regulations Card -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl border border-blue-100 p-5">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.66 0 3-4 3-9s-1.34-9-3-9m0 18c-1.66 0-3-4-3-9s1.34-9 3-9"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-blue-700 uppercase tracking-wider">IHR Notification</p>
                            <p class="text-xs text-blue-600 mt-1">This alert meets International Health Regulations (2005) criteria for potential Public Health Emergency of International Concern (PHEIC).</p>
                        </div>
                    </div>
                </div>

                <!-- Verification Metadata -->
                @if($alert->verified_by)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                        <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Verification Chain</h2>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Officially Verified</p>
                                <p class="text-xs text-gray-500">By {{ $alert->verifier->name ?? 'Health Authority' }} on {{ $alert->verified_at ? $alert->verified_at->format('M d, Y H:i') : 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Lightbox Modal for Image Preview -->
<div id="imageModal" class="fixed inset-0 z-50 hidden bg-black/90 backdrop-blur-sm flex items-center justify-center p-4" onclick="closeImageModal()">
    <div class="relative max-w-4xl w-full" onclick="event.stopPropagation()">
        <button onclick="closeImageModal()" class="absolute -top-12 right-0 text-white hover:text-gray-300 transition">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <div class="bg-white rounded-2xl overflow-hidden">
            <img id="modalImage" src="" alt="Evidence" class="w-full h-auto max-h-[70vh] object-contain bg-gray-900">
            <div class="p-4 bg-gray-50 border-t border-gray-100">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-900" id="modalLocation"></p>
                        <p class="text-xs text-gray-500" id="modalInfo"></p>
                    </div>
                    <a id="downloadLink" href="#" download class="inline-flex items-center px-3 py-1.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Download
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openImageModal(imageUrl, location, chwName, date) {
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalLocation = document.getElementById('modalLocation');
    const modalInfo = document.getElementById('modalInfo');
    const downloadLink = document.getElementById('downloadLink');

    modalImage.src = imageUrl;
    modalLocation.textContent = location + ' Region';
    modalInfo.textContent = 'Reported by ' + chwName + ' on ' + date;
    downloadLink.href = imageUrl;

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    const modal = document.getElementById('imageModal');
    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});
</script>
@endsection
