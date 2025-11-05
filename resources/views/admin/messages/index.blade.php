@extends('layouts.master')

@section('title', 'Messages')

@section('content')
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Inbox</h3>
    </div>

    <div class="box-body no-padding">
        @forelse($messages as $message)
            <a href="{{ route('messages.show', $message) }}" 
               class="list-group-item {{ !$message->is_read ? 'bg-info' : '' }}" 
               style="display: block; border-bottom: 1px solid #f4f4f4;">
               
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $message->name }}</strong>
                        @if(!$message->is_read)
                            <span class="label label-primary ml-2">New</span>
                        @endif
                    </div>
                    <small class="text-muted">{{ $message->created_at->diffForHumans() }}</small>
                </div>
                <p class="mb-0"><strong>{{ $message->subject }}</strong></p>
                <p class="text-muted">{{ Illuminate\Support\Str::limit($message->message, 100) }}</p>
            </a>
        @empty
            <div class="text-center p-5">
                <i class="fa fa-envelope-open-o fa-3x text-gray"></i>
                <h4>No messages</h4>
                <p>Get started by sending a new message through the contact form.</p>
            </div>
        @endforelse
    </div>

    @if($messages->hasPages())
        <div class="box-footer text-center">
            {{ $messages->links() }}
        </div>
    @endif
</div>
@endsection
