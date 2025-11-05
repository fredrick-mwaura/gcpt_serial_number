@extends('layouts.master')

@section('title', 'View Message')

@section('content')
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">{{ $message->title ?? 'Message Details' }}</h3>
        <div class="box-tools pull-right">
            <span class="label label-default">{{ $message->created_at->format('M j, Y g:i A') }}</span>
        </div>
    </div>

    <div class="box-body">
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th style="width: 200px;">Title</th>
                    <td>{{ $message->title }}</td>
                </tr>
                <tr>
                    <th>First Name</th>
                    <td>{{ $message->firstName }}</td>
                </tr>
                <tr>
                    <th>Last Name</th>
                    <td>{{ $message->lastName }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td>{{ $message->phone }}</td>
                </tr>
                <tr>
                    <th>City</th>
                    <td>{{ $message->city }}</td>
                </tr>
                <tr>
                    <th>Interest</th>
                    <td>{{ $message->interest }}</td>
                </tr>
                <tr>
                    <th>Message</th>
                    <td>{!! nl2br(e($message->message)) !!}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="box-footer clearfix">
        <a href="{{ route('messages.index') }}" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Back to Inbox
        </a>

        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->title ?? $message->subject }}" class="btn btn-primary pull-right">
            <i class="fa fa-reply"></i> Reply
        </a>
    </div>
</div>
@endsection
