@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <div class="auth__hero">
        <div class="auth__form--container">
            <h1>Secure Payment</h1>
            <p>You selected the <strong>{{ strtoupper($plan) }}</strong> plan</p>

            <form id="paymentForm" class="active">

                <!-- Cardholder Name -->
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" placeholder="Cardholder Name" required>
                </div>

                <!-- Card Number -->
                <div class="input-group">
                    <i class="far fa-credit-card"></i>
                    <input type="text" placeholder="Card Number" maxlength="16" required>
                </div>

                <div class="row" style="display:flex; gap:10px;">
                    <!-- Expiry -->
                    <div class="input-group" style="flex:1;">
                        <i class="far fa-calendar"></i>
                        <input type="text" placeholder="MM/YY" required>
                    </div>

                    <!-- CVV -->
                    <div class="input-group" style="flex:1;">
                        <i class="fas fa-lock"></i>
                        <input type="text" placeholder="CVV" maxlength="3" required>
                    </div>
                </div>

                <button type="submit">Pay Now</button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const btn = e.target.querySelector('button');
    btn.innerText = 'Processing...';
    btn.disabled = true;

    // Loader bar
    const loader = document.createElement('div');
    loader.style.height = '4px';
    loader.style.background = '#fff';
    loader.style.width = '0%';
    loader.style.marginBottom = '15px';
    loader.style.borderRadius = '4px';
    e.target.prepend(loader);

    let width = 0;
    const interval = setInterval(() => {
        width += 5;
        loader.style.width = width + '%';
        if (width >= 100) clearInterval(interval);
    }, 75);

    setTimeout(() => {
        window.location.href = "/"; // or route('home')
    }, 1500);
});
</script>
@endsection
