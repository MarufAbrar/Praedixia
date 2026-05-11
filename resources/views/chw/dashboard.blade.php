@extends('layouts.app')

@section('title', 'CHW Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-4">CHW Dashboard</h2>
        <p class="text-gray-600">Welcome, {{ auth()->user()->name }}!</p>
        <p class="text-gray-600 mt-2">Role: Community Health Worker</p>

        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
            <p class="text-blue-800">✅ Authentication working! You can now build the report submission form here.</p>
        </div>
    </div>
</div>
@endsection
