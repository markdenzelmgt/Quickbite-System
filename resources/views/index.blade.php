@extends('layouts.app')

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
    @auth
        <h2>Welcome, {{ Auth::user()->name }}!</h2>
    @endauth

    <!-- Hero Section -->
    <div class="main">
        <div class="main__container">
            <div class="main__content">
                <h1>QUCIKBITE</h1>
                <h2>SYSTEM</h2>
                <p>Crave it, Grab it, Go!</p>
                <button class="main__btn">
                    <a href="#services" id="getStartedBtn">Get Started</a>
                </button>
            </div>
            <div class="main__img--container">
                <img src="{{ asset('images/undraw_hamburger_falh.svg') }}" alt="pic" id="main__main">
            </div>
        </div>
    </div>
</div>

<!-- Services Section -->
<div class="services" id = "services">
    <h1>See What The Hype Is About</h1>

    <div class="services__container">

        <!-- CARD 1: Restaurants -->
        <div class="services__card restaurant">
            <h2>Restaurants</h2>
            <p>Browse Different Restaurants, Menus & Orders</p>
            <div class="services__buttons">
                <a href="/restaurant">
                    <button>Restaurants</button>
                </a>
            </div>
        </div>

        <!-- CARD 2: Customer Ad -->
        <div class="services__card food">
            <h2>Manage Your Restaurant</h2>
            <p>Easy, Safe, and Secured</p>
            <div class="services__buttons">
                <a href="/manage">
                    <button>Manage</button>
                </a>
            </div>
        </div>

        <!-- CARD 3: Delivery Agents -->
        <div class="services__card delivery">
            <h2>Delivery Partners</h2>
            <p>Accept orders & update delivery status</p>
            <div class="services__buttons">
                <a href="https://www.odoo.com/app/inventory?utm_source=google&utm_medium=cpc&utm_campaign=MEA-High-EN-Inventory_Free-Broad&gad_source=1&gad_campaignid=19261069626&gbraid=0AAAAAD_peRsX9jaFOsRbQdYSccDlQqymH&gclid=Cj0KCQiAgP_JBhD-ARIsANpEMxwt0UwFTkBQRDU9i9MGX0OJLIHZSN_2Wr8f31NG7V9S6zIy3s9R4z8aAmfHEALw_wcB"
                   target="_blank">
                    <button>Delivery</button>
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
