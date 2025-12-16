@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/restaurant.css') }}">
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

<!-- Welcome Message -->
<div class="welcome-message">
    <h1>CRAVING YOUR FAVORITE RESTAURANTS?</h1>
    <!-- Search Box -->
    <form action="/restaurant" method="GET" style="margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
        <input type="text" placeholder="Search for a restaurant" 
               style="padding: 10px 15px; width: 300px; border-radius: 25px; border: 1px solid #ccc; outline: none; font-size: 16px;">
        <button type="submit" 
                style="padding: 10px 20px; borde-radius: 25px; border: none; background-color: #d41111; color: white; cursor: pointer; font-size: 16px;">
            Search
        </button>
    </form>
    </div>
</div>

<!-- Restaurants Cards Section -->
<div class="services" id="services">
    <h1>Our Top Restaurants</h1>

    <div class="services__container">
        <!-- CARD 1: McDonalds -->
        <div class="services__card mcdo" style="background-image: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(17,17,17,0.6) 100%), url('{{ asset('images/pic5.png') }}');">
            <h2>MCDONALDS</h2>
            <p>I'm lovin' it!</p>
            <div class="services__buttons">
                <a href="https://www.mcdonalds.com/ae/en-ae.html" target="_blank">
                    <button>Get Food</button>
                </a>
            </div>
        </div>

        <!-- CARD 2: Hardees -->
        <div class="services__card hardees" style="background-image: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(17,17,17,0.6) 100%), url('{{ asset('images/pic6.jpg') }}');">
            <h2>Hardees</h2>
            <p>Best-Burger in Town!</p>
            <div class="services__buttons">
                <a href="https://uae.hardees.me/en/home" target="_blank">
                    <button>Get Food</button>
                </a>
            </div>
        </div>

        <!-- CARD 3: KFC -->
        <div class="services__card kfc" style="background-image: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(17,17,17,0.6) 100%), url('{{ asset('images/pic7.jpg') }}');">
            <h2>KFC</h2>
            <p>Finger-Licking Fried Chicken</p>
            <div class="services__buttons">
                <a href="https://uae.kfc.me/en/home" target="_blank">
                    <button>Get Food</button>
                </a>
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

