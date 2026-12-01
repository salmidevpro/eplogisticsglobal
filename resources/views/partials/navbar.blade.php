<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="EP Logistics Global home">
            <img src="{{ asset('ep.jpg') }}" alt="EP Global Logistics — Your Cargo, Our Priority">
        </a>

        <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
            <span aria-hidden="true">☰</span>
        </button>

        <nav class="main-nav" aria-label="Main navigation">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
            <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
            <a class="{{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a>
            <a class="{{ request()->routeIs('track') ? 'active' : '' }}" href="{{ route('track') }}">Track Shipment</a>
            <a href="{{ route('home') }}#why-us">Why Us</a>
            <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
            <a class="button button-small nav-cta" href="{{ route('contact') }}">Get a Quote <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
