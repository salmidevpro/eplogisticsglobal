<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-about">
            <a class="brand brand-light" href="{{ route('home') }}">
                <img src="{{ asset('ep.jpg') }}" alt="EP Global Logistics — Your Cargo, Our Priority">
            </a>
            <p>Connecting businesses and destinations through thoughtful, customer-focused logistics solutions.</p>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
        <div>
            <h3>Explore</h3>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('services') }}">Our Services</a>
            <a href="{{ route('track') }}">Track Shipment</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>
        <div>
            <h3>Services</h3>
            <a href="{{ route('services') }}#air-freight">Air Freight</a>
            <a href="{{ route('services') }}#sea-freight">Sea Freight</a>
            <a href="{{ route('services') }}#road-transport">Road Transportation</a>
            <a href="{{ route('services') }}#cargo">Cargo Handling</a>
            <a href="{{ route('services') }}#door-to-door">Door-to-Door Delivery</a>
            <a href="{{ route('services') }}#customs">Customs Brokerage</a>
            <a href="{{ route('services') }}#procurement">Procurement</a>
            <a href="{{ route('services') }}#fulfillment">E-Commerce Fulfillment</a>
        </div>
        <div>
            <h3>Contact</h3>
            <p><i class="fa-solid fa-location-dot"></i> Lagos: House 20, 321 Road, E Close, Festac Town, Lagos 102102.</p>
            <p><i class="fa-solid fa-location-dot"></i> Ibadan: 8 Oladimeji Street, Ventenary Junction, Mokola-Sango Road, Ibadan.</p>
            <p><i class="fa-solid fa-phone"></i> <a href="tel:+2347070618000">07070618000</a></p>
            <a class="footer-contact-link" href="{{ route('contact') }}">Send an enquiry <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; {{ date('Y') }} EP Logistics Global. All rights reserved.</span>
        <span>Moving your world with purpose.</span>
    </div>
</footer>
