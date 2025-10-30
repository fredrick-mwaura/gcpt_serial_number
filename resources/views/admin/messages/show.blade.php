@extends('layouts.admin')

@section('title', 'View Message')

@section('content')
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    {{ $message->subject }}
                </h3>
                <div class="flex-shrink-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        {{ $message->created_at->format('M j, Y g:i A') }}
                    </span>
                </div>
            </div>
            <div class="mt-1 max-w-2xl text-sm leading-5 text-gray-500">
                <p>From: {{ $message->name }} &lt;{{ $message->email }}&gt;</p>
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="prose max-w-none">
                {!! nl2br(e($message->message)) !!}
            </div>
        </div>
        <div class="px-4 py-4 border-t border-gray-200 sm:px-6">
            <div class="flex justify-between">
                <span class="inline-flex rounded-md shadow-sm">
                    <a href="{{ route('messages.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm leading-5 font-medium rounded-md text-gray-700 bg-white hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue active:bg-gray-50 active:text-gray-800 transition ease-in-out duration-150">
                        <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        Back to Inbox
                    </a>
                </span>
                <span class="inline-flex rounded-md shadow-sm">
                    <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm leading-5 font-medium rounded-md text-white bg-primary hover:bg-primary-dark focus:outline-none focus:border-primary-dark focus:shadow-outline-primary active:bg-primary-darker transition ease-in-out duration-150">
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                        </svg>
                        Reply
                    </a>
                </span>
            </div>
        </div>
    </div>
@endsection
