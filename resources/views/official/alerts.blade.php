@extends('layouts.app')

@section('title', 'All Alerts')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <span>Alerts</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">All Alerts</span>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Alerts</h1>
        <p class="text-gray-500 mt-1 text-sm">Monitor and manage outbreak alerts</p>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm mb-6 p-5">
        <form method="GET" action="{{ route('official.alerts') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search alerts..." class="px-3 py-2 border border-gray-200 rounded-lg focus:ring-primary focus:border-primary">
            <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg focus:ring-primary focus:border-primary">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="dismissed" {{ request('status') == 'dismissed' ? 'selected' : '' }}>Dismissed</option>
            </select>
            <select name="risk" class="px-3 py-2 border border-gray-200 rounded-lg focus:ring-primary focus:border-primary">
                <option value="">All Risk Levels</option>
                <option value="high" {{ request('risk') == 'high' ? 'selected' : '' }}>High Risk</option>
                <option value="medium" {{ request('risk') == 'medium' ? 'selected' : '' }}>Medium Risk</option>
                <option value="low" {{ request('risk') == 'low' ? 'selected' : '' }}>Low Risk</option>
            </select>
            <select name="location" class="px-3 py-2 border border-gray-200 rounded-lg focus:ring-primary focus:border-primary">
                <option value="">All Locations</option>
                @foreach($locations as $loc)
                <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">Apply Filters</button>
        </form>
    </div>

    <!-- Alerts Table -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Risk</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Disease</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Location</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Created</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($alerts as $alert)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <span class="text-xl">
                                @if($alert->risk_level == 'high') 🔴
                                @elseif($alert->risk_level == 'medium') 🟡
                                @else 🟢
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $alert->disease }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $alert->location }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $alert->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                                @if($alert->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($alert->status == 'verified') bg-emerald-100 text-emerald-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($alert->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('official.alerts.show', $alert->id) }}" class="text-primary hover:text-primary-dark text-sm font-medium">View →</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">No alerts found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $alerts->links() }}
        </div>
    </div>
</div>
@endsection
