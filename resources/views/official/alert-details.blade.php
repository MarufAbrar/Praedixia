@extends('layouts.app')

@section('title', 'Alert Details')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('official.alerts') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Alerts
        </a>
    </div>

    <!-- Alert Header -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden mb-6">
        <div class="px-6 py-5 border-b border-gray-100 flex flex-wrap justify-between items-center gap-4">
            <div>
                <div class="flex items-center space-x-3 mb-2">
                    <span class="text-2xl">
                        @if($alert->risk_level == 'high') 🔴
                        @elseif($alert->risk_level == 'medium') 🟡
                        @else 🟢
                        @endif
                    </span>
                    <h1 class="text-xl font-bold text-gray-900">{{ $alert->disease }} Outbreak Risk</h1>
                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                        @if($alert->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($alert->status == 'verified') bg-emerald-100 text-emerald-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($alert->status) }}
                    </span>
                </div>
                <p class="text-sm text-gray-500">{{ $alert->location }} Region • Generated {{ $alert->created_at->diffForHumans() }}</p>
            </div>

            @if($alert->status == 'pending')
            <div class="flex space-x-3">
                <form method="POST" action="{{ route('official.alerts.verify', $alert->id) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        ✓ Verify Alert
                    </button>
                </form>
                <form method="POST" action="{{ route('official.alerts.dismiss', $alert->id) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        ✗ Dismiss
                    </button>
                </form>
            </div>
            @endif
        </div>

        <!-- AI Reasoning -->
        <div class="px-6 py-4 bg-gray-50/30">
            <div class="flex items-start space-x-3">
                <svg class="w-5 h-5 text-primary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">AI Risk Analysis</p>
                    <p class="text-sm text-gray-700 mt-1">{{ $alert->ai_reasoning ?? 'No additional reasoning provided.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Triggering Reports -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Triggering CHW Reports</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($triggeringReports as $report)
                    <div class="p-4 hover:bg-gray-50 transition">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $report->location }} Region</p>
                                <p class="text-xs text-gray-500 mt-1">Symptoms: {{ $report->symptom }}</p>
                                <p class="text-xs text-gray-500">{{ $report->cases }} cases reported</p>
                                @if($report->notes)
                                <p class="text-xs text-gray-400 mt-1">Notes: {{ $report->notes }}</p>
                                @endif
                            </div>
                            <span class="text-xs text-gray-400">{{ $report->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="p-6 text-center text-gray-500">No triggering reports found</div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Reports from Location -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Recent Reports from {{ $alert->location }}</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($recentReports as $report)
                    <div class="p-4 hover:bg-gray-50 transition">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ ucfirst($report->symptom) }}</p>
                                <p class="text-xs text-gray-500">{{ $report->cases }} cases</p>
                                @if($report->notes)
                                <p class="text-xs text-gray-400 mt-1">{{ Str::limit($report->notes, 100) }}</p>
                                @endif
                            </div>
                            <span class="text-xs text-gray-400">{{ $report->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="p-6 text-center text-gray-500">No recent reports</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Climate Data Card -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Climate Data</h2>
                </div>
                <div class="p-5 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Rainfall:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $climateData->rainfall ?? 'N/A' }} mm</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Temperature:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $climateData->temperature ?? 'N/A' }} °C</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Flooding Risk:</span>
                        <span class="text-sm font-medium {{ $climateData->flooding ? 'text-red-600' : 'text-green-600' }}">
                            {{ $climateData->flooding ? 'High Risk' : 'Low Risk' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Response Actions Card -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Response Actions</h2>
                </div>
                <div class="p-5 space-y-3">
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Deploy rapid response team</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Alert nearby health facilities</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Pre-position medical supplies</span>
                    </div>
                </div>
            </div>

            <!-- Verified Info -->
            @if($alert->verified_by)
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Verification Info</h2>
                </div>
                <div class="p-5 space-y-2 text-sm">
                    <p class="text-gray-600">Verified by: <span class="font-medium text-gray-900">{{ $alert->verifier->name ?? 'Unknown' }}</span></p>
                    <p class="text-gray-600">Verified at: <span class="font-medium text-gray-900">{{ $alert->verified_at ? $alert->verified_at->format('F j, Y g:i A') : 'N/A' }}</span></p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
