@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/manage.css') }}">
@endpush

@section('content')
<!-- Navbar Section -->
<nav class="navbar">
    <div class="navbar__container">
        <a href="/" id="navbar__logo">
            <i class="fa-solid fa-burger" style="color: #d41111;"></i> QUICKBITE
        </a>
        <div class="navbar__toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
        <ul class="navbar__menu">
            <li class="navbar__item"><a href="/" class="navbar__links">Home</a></li>
            <li class="navbar__item"><a href="/restaurant" class="navbar__links">Restaurants</a></li>
            <li class="navbar__item"><a href="/manage" class="navbar__links">Manage</a></li>
            <li class="navbar__btn"><a href="/auth" class="button">Sign Up</a></li>
        </ul>
    </div>
</nav>

<!-- Hero Section -->
<div class="main">
    <div class="main__container">
        <div class="main__content">
            <h1>WANT TO MANAGE YOUR OWN RESTAURANT?</h1>
            <p>Be a part of our Food Empire!</p>
            <button class="main__btn">
                <a href="#services" id="getStartedBtn">See Plans</a>
            </button>
        </div>
    </div>
</div>

<!-- Services Section -->
<div class="services" id="services">
    <h1>Choose Your Plan</h1>

    <div class="services__container">

        <!-- CARD 1: Free Plan -->
        <div class="services__card free">
            <h2>Free</h2>
            <p>Basic access to manage your restaurant with limited features.</p>
            <div class="services__buttons">
                <button>
                    Choose Free
                </button>
            </div>
        </div>

        <!-- CARD 2: Pro Plan -->
        <div class="services__card pro">
            <h2>Pro</h2>
            <p>Unlock advanced features and analytics for your restaurant.</p>
            <div class="services__buttons">
                <button onclick="window.location.href='{{ route('payment', 'pro') }}'">
                    Choose Pro
                </button>
            </div>
        </div>

        <!-- CARD 3: Premium Plan -->
        <div class="services__card premium">
            <h2>Premium</h2>
            <p>Full access to all features, priority support, and exclusive tools.</p>
            <div class="services__buttons">
                <button onclick="window.location.href='{{ route('payment', 'premium') }}'">
                    Choose Premium
                </button>
            </div>
        </div>

    </div>
</div>

<!-- Footer Section -->
<div class="footer__container">
    <div class="footer__link">
        <div class="footer__link--wrapper">
            <div class="footer__link--items">
                <h2>About Us</h2>
                <a href="/signup">How it works</a>
                <a href="/">Testimonials</a>
                <a href="/">Careers</a>
                <a href="/">Investments</a>
                <a href="/">Terms of Services</a>
            </div>
            <div class="footer__link--items">
                <h2>Contact Us</h2>
                <a href="/">Contacts</a>
                <a href="/">Support</a>
                <a href="/">Destinations</a>
                <a href="/">Sponsorships</a>
            </div>
            <div class="footer__link--items">
                <h2>Videos</h2>
                <a href="/">Submit Video</a>
                <a href="/">Ambassadors</a>
                <a href="/">Agency</a>
                <a href="/">Influencers</a>
            </div>
            <div class="footer__link--items">
                <h2>Social Media</h2>
                <a href="/">Instagram</a>
                <a href="/">Facebook</a>
                <a href="/">Youtube</a>
                <a href="/">Twitter</a>
            </div>
        </div>
    </div>

    <div class="social__media">
        <div class="social__media--wrap">
            <div class="foot__logo">
                <a href="/" id="footer__logo"><i class="fa-solid fa-burger" style="color: #d41111;"></i>QUICKBITE</a>
            </div>
            <p class="website__right">© QUICKBITE 2025. All Rights Reserved</p>
            <div class="social__icons">
                <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-linkedin"></i></a>
                <a href="/" class="social__icon--link" target="_blank"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
