@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-red-600 mb-4">403 - Forbidden</h1>
        <p class="text-xl text-gray-700 mb-8">You don't have permission to access this page.</p>
        <a href="/dashboard" class="px-4 py-2 bg-[#007D7D] text-white rounded hover:bg-[#006666]">
            Return to Dashboard
        </a>
    </div>
</div>
@endsection