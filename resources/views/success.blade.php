@extends('layouts.app')

@section('content')
<div class="auth__hero">
    <div class="auth__form--container" style="text-align:center;">
        <h1>Payment Successful 🎉</h1>
        <p>Your subscription is now active.</p>

        <a href="/dashboard" class="auth__form--container button" 
           style="display:inline-block; margin-top:20px; text-decoration:none; text-align:center;">
            Go to Dashboard
        </a>
    </div>
</div>
@endsection
