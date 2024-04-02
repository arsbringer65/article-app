{{-- @dd(auth()->user()) --}}
@extends('_layout.app')

@section('title', 'Verify Email')

@section('content')
    <div>

        <h1 class="text-center">Email Verification</h1>
        @include('_component.messages')
        <div class="card p-3 m-auto" style="width: 18em; min-width:50%;">
            <p>Please verify your email address.</p>
            
        </div>
    </div>

    {{-- @include('_component.messages') --}}
@endsection
