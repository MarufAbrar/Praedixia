@extends('layouts.app')

@section('title', 'Report #' . str_pad($report->id, 4, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('chw.reports.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary transition group">
            <svg class="w-4 h-4 mr-1 group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to all reports
        </a>
    </div>

    <!-- Header Section -->
    <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
        <div>
            <div class="flex items-center space-x-3 mb-2">
                <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Report #{{ str_pad($report->id, 4, '0', STR_PAD_LEFT) }}</h1>
                    <p class="text-sm text-gray-500">Submitted {{ $report->created_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span>
                Submitted
            </span>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content - 2 columns -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Report Details Card -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Report Details</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    <!-- Location -->
                    <div class="px-6 py-4 flex items-start">
                        <div class="w-32 flex-shrink-0">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                </svg>
                                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Location</span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ $report->location }} Region</p>
                        </div>
                    </div>

                    <!-- Symptoms -->
                    <div class="px-6 py-4 flex items-start">
                        <div class="w-32 flex-shrink-0">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Symptoms</span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap gap-2">
                                @foreach(explode(', ', $report->symptom) as $symptom)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-gray-100 text-gray-700">
                                        {{ ucfirst($symptom) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Cases -->
                    <div class="px-6 py-4 flex items-start">
                        <div class="w-32 flex-shrink-0">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Cases</span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-900">{{ $report->cases }} <span class="font-normal text-gray-500">people affected</span></p>
                        </div>
                    </div>

                    <!-- Notes -->
                    @if($report->notes)
                    <div class="px-6 py-4 flex items-start">
                        <div class="w-32 flex-shrink-0">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $report->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Evidence Card with Download & View Buttons -->
            @if($report->image_path)
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30 flex justify-between items-center">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Supporting Evidence</h2>
                    <div class="flex items-center space-x-2">
                        <!-- View Button -->
                        <a href="{{ asset('storage/' . $report->image_path) }}"
                           target="_blank"
                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View
                        </a>
                        <!-- Download Button -->
                        <a href="{{ asset('storage/' . $report->image_path) }}"
                           download
                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-dark transition">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Download
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="relative group">
                        <img src="{{ asset('storage/' . $report->image_path) }}"
                             alt="Report evidence"
                             class="rounded-lg border border-gray-200 shadow-sm max-h-96 w-full object-cover">
                        <!-- Overlay with quick actions on hover -->
                        <div class="absolute inset-0 bg-black/50 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center space-x-4">
                            <a href="{{ asset('storage/' . $report->image_path) }}"
                               target="_blank"
                               class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-white/20 rounded-lg hover:bg-white/30 transition backdrop-blur-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Full Screen
                            </a>
                            <a href="{{ asset('storage/' . $report->image_path) }}"
                               download
                               class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-dark transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Download
                            </a>
                        </div>
                    </div>
                    <!-- File Info -->
                    <div class="mt-3 flex items-center justify-between text-xs text-gray-500">
                        <div class="flex items-center space-x-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>Image attached</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            <span>Click Download to save to your device</span>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <!-- No Evidence Card -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Supporting Evidence</h2>
                </div>
                <div class="p-12 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-500">No supporting evidence attached to this report.</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar - 1 column -->
        <div class="space-y-6">
            <!-- Metadata Card -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Metadata</h2>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <div class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Report ID</div>
                        <p class="text-sm font-mono text-gray-900">#{{ str_pad($report->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Submitted By</div>
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-primary/10 rounded-full flex items-center justify-center">
                                <span class="text-xs font-medium text-primary">{{ substr($report->chw_name, 0, 1) }}</span>
                            </div>
                            <p class="text-sm text-gray-900">{{ $report->chw_name }}</p>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Created</div>
                        <p class="text-sm text-gray-900">{{ $report->created_at->format('F j, Y') }}</p>
                        <p class="text-xs text-gray-400">{{ $report->created_at->format('g:i A') }}</p>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Last Updated</div>
                        <p class="text-sm text-gray-900">{{ $report->updated_at->format('F j, Y') }}</p>
                        <p class="text-xs text-gray-400">{{ $report->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Status</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm text-gray-600">Current Status</span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span>
                            Submitted
                        </span>
                    </div>
                    <div class="relative pt-1">
                        <div class="flex mb-2 items-center justify-between">
                            <div>
                                <span class="text-xs font-semibold inline-block text-emerald-600">Complete</span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-semibold inline-block text-emerald-600">100%</span>
                            </div>
                        </div>
                        <div class="overflow-hidden h-2 text-xs flex rounded-full bg-gray-100">
                            <div style="width: 100%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-emerald-500 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Actions</h2>
                </div>
                <div class="p-5 space-y-3">
                    <a href="{{ route('chw.reports.create') }}" class="flex items-center justify-between w-full px-3 py-2 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <span>Create New Report</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </a>
                    <button onclick="window.print()" class="flex items-center justify-between w-full px-3 py-2 text-sm font-medium text-gray-500 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <span>Print Report</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                    </button>
                    @if($report->image_path)
                    <a href="{{ asset('storage/' . $report->image_path) }}"
                       download
                       class="flex items-center justify-between w-full px-3 py-2 text-sm font-medium text-primary bg-primary/5 rounded-lg hover:bg-primary/10 transition">
                        <span>Download Evidence</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
