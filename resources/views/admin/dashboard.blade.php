@extends('layouts.admin')
{{-- @extends('layouts.master') --}}

@section('title', 'Dashboard')

@section('content')
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
        <!-- Total Messages Card -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs">
            <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Total Messages</p>
                <p class="text-lg font-semibold text-gray-700">
                    {{ \App\Models\Message::count() }}
                </p>
            </div>
        </div>

        <!-- Unread Messages Card -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Unread Messages</p>
                <p class="text-lg font-semibold text-gray-700">
                    {{ \App\Models\Message::where('is_read', false)->count() }}
                </p>
            </div>
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Recent Messages</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse(\App\Models\Message::latest()->take(5)->get() as $message)
                <a href="{{ route('messages.show', $message) }}" class="block hover:bg-gray-50 transition-colors duration-150">
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-primary truncate">
                                {{ $message->name }}
                                @if(!$message->is_read)
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        New
                                    </span>
                                @endif
                            </p>
                            <div class="ml-2 flex-shrink-0">
                                <p class="text-sm text-gray-500">
                                    {{ $message->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        <p class="mt-1 text-sm text-gray-700">
                            {{ $message->subject }}
                        </p>
                        <p class="mt-1 text-sm text-gray-500 truncate">
                            {{ \Illuminate\Support\Str::limit($message->message, 100) }}
                        </p>
                    </div>
                </a>
            @empty
                <div class="px-6 py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No messages</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        No messages have been received yet.
                    </p>
                </div>
            @endforelse
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            <a href="{{ route('messages.index') }}" class="text-sm font-medium text-primary hover:text-primary-dark">
                View all messages
            </a>
        </div>
    </div>
@endsection
