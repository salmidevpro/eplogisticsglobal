@extends('layouts.app')

@section('title', 'Home')
@section('description', 'Discover EP Logistics Global logistics and freight solutions.')

@section('content')
<section class="home-hero">
    <div class="hero-scene">
        <div class="hero-scene-image" role="img" aria-label="Cargo ship and aircraft moving freight around the world"></div>
        <div class="container hero-scene-inner">
            <div class="hero-copy reveal">
                <span class="eyebrow"><span></span> EP Global Logistics</span>
                <h1>Moving Your World.<br><em>Delivering Beyond</em><br>Boundaries.</h1>
                <p>Global logistics solutions for a faster, smarter and more connected world.</p>
                <div class="hero-actions">
                    <a class="button" href="{{ route('contact') }}">Get a Quote <span aria-hidden="true">→</span></a>
                    <a class="button button-outline" href="{{ route('services') }}">Explore Services</a>
                </div>
            </div>
            <div class="hero-track-card reveal">
                <span class="track-card-icon" aria-hidden="true">◎</span>
                <div><span class="eyebrow">Shipment updates</span><h2>Track your cargo</h2><p>Enter your tracking number to get help with your shipment.</p></div>
                <form action="{{ route('track') }}" method="get" class="track-form">
                    <label class="visually-hidden" for="hero-tracking-code">Tracking number</label>
                    <input id="hero-tracking-code" name="code" type="text" placeholder="Enter tracking number" required maxlength="60">
                    <button type="submit" aria-label="Track shipment">→</button>
                </form>
                <a class="track-card-link" href="{{ route('track') }}">How tracking works <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <span class="hero-flight-path" aria-hidden="true"></span>
    </div>
    <div class="container hero-stats">
        <div class="stat-item"><i aria-hidden="true">◎</i><div><strong>Global</strong><small>Freight connections</small></div></div>
        <div class="stat-item"><i aria-hidden="true">✈</i><div><strong>Air, Sea & Road</strong><small>Flexible transport</small></div></div>
        <div class="stat-item"><i aria-hidden="true">▦</i><div><strong>End to End</strong><small>Cargo coordination</small></div></div>
        <div class="stat-item"><i aria-hidden="true">◉</i><div><strong>24/7 Support</strong><small>Here when you need us</small></div></div>
    </div>
</section>

<section class="section section-intro">
    <div class="container split-intro">
        <div class="section-heading reveal">
            <span class="eyebrow">Who we are</span>
            <h2>More than moving cargo. <em>Moving possibilities.</em></h2>
        </div>
        <div class="intro-copy reveal">
            <p>Every shipment matters. Behind every delivery is a business commitment, a customer expectation and an opportunity to grow. EP Logistics Global is focused on helping customers navigate their logistics needs with care and clarity.</p>
            <a class="text-link" href="{{ route('about') }}">Discover EP Logistics Global <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="section services-preview" id="services">
    <div class="container">
        <div class="section-heading section-heading-center reveal">
            <span class="eyebrow">What we do</span>
            <h2>Logistics solutions for <em>every journey.</em></h2>
            <p>Explore service options designed to support the movement of your goods.</p>
        </div>
        <div class="service-cards">
            <article class="service-card reveal">
                <div class="service-card-image"><img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=900&q=85" alt="Passenger and cargo aircraft in the sky"></div>
                <div class="service-card-body"><span class="service-icon" aria-hidden="true">✈</span><h3>Express Air Freight</h3><p>Priority airport-to-airport and door-to-door cargo across Nigeria, the UK, USA and Canada, with weekly departures and rapid customs clearance.</p><a href="{{ route('services') }}#air-freight">Explore service <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-card reveal">
                <div class="service-card-image"><img src="https://images.unsplash.com/photo-1769144256207-bc4bb75b29db?auto=format&fit=crop&w=900&q=85" alt="Cargo ship carrying colorful containers at a busy port"></div>
                <div class="service-card-body"><span class="service-icon" aria-hidden="true">⚓</span><h3>Ocean &amp; Sea Freight</h3><p>Cost-effective FCL and LCL shipping, plus RoRo vehicle transport for heavy machinery and bulk cargo.</p><a href="{{ route('services') }}#sea-freight">Explore service <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-card reveal">
                <div class="service-card-image"><img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=900&q=85" alt="Freight truck on a road"></div>
                <div class="service-card-body"><span class="service-icon" aria-hidden="true">⇢</span><h3>Door-to-Door Delivery</h3><p>Pickup from London, Houston, Toronto or Lagos, with delivery to your recipient’s address worldwide.</p><a href="{{ route('services') }}#door-to-door">Explore service <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-card reveal">
                <div class="service-card-image"><img src="https://images.unsplash.com/photo-1672552226669-f6c3041972ea?auto=format&fit=crop&w=900&q=85" alt="Warehoused boxes organized for inventory and shipment"></div>
                <div class="service-card-body"><span class="service-icon" aria-hidden="true">✓</span><h3>Customs Brokerage</h3><p>Customs clearance and compliant documentation for shipments moving through Nigeria, the UK, US and Canada.</p><a href="{{ route('services') }}#customs">Explore service <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-card reveal">
                <div class="service-card-image"><img src="https://images.unsplash.com/photo-1749244768351-2726dc23d26c?auto=format&fit=crop&w=900&q=85" alt="Warehouse shelves with goods ready for fulfillment"></div>
                <div class="service-card-body"><span class="service-icon" aria-hidden="true">◇</span><h3>Procurement &amp; Shop-For-Me</h3><p>Shop from Amazon, eBay, UK high-street brands or US suppliers. We can consolidate, repackage and ship your purchases.</p><a href="{{ route('services') }}#procurement">Explore service <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-card reveal">
                <div class="service-card-image"><img src="https://images.unsplash.com/photo-1721937127582-ed331de95a04?auto=format&fit=crop&w=900&q=85" alt="Boxes and pallets organized for order fulfillment"></div>
                <div class="service-card-body"><span class="service-icon" aria-hidden="true">▦</span><h3>E-Commerce Fulfillment</h3><p>Warehousing, inventory management and international last-mile distribution for cross-border merchants and global brands.</p><a href="{{ route('services') }}#fulfillment">Explore service <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
        </div>
        <div class="center-action"><a class="button button-outline" href="{{ route('services') }}">View all services <i class="fa-solid fa-arrow-right"></i></a></div>
    </div>
</section>

<section class="corridors-section section" id="corridors">
    <div class="container">
        <div class="section-heading section-heading-center reveal">
            <span class="eyebrow">Worldwide connections</span>
            <h2>Primary International <em>Shipping Corridors</em></h2>
            <p>Bidirectional air and sea cargo lanes linking West Africa, Europe and North America, supported by dedicated consolidation warehouses.</p>
        </div>
        <div class="corridor-grid">
            <article class="corridor-card reveal">
                <span class="corridor-flags" aria-label="United Kingdom to Nigeria">
                    <img src="https://s.w.org/images/core/emoji/17.0.2/svg/1f1ec-1f1e7.svg" alt="" loading="lazy" decoding="async">
                    <span aria-hidden="true">↔</span>
                    <img src="https://s.w.org/images/core/emoji/17.0.2/svg/1f1f3-1f1ec.svg" alt="" loading="lazy" decoding="async">
                </span>
                <h3>UK ↔ Nigeria Express Lane</h3>
                <p>Weekly consolidated air departures from London and Manchester to Lagos, Abuja and Port Harcourt in 3–5 days, plus commercial exports from Nigeria to the UK.</p>
            </article>
            <article class="corridor-card reveal">
                <span class="corridor-flags" aria-label="United States to Nigeria">
                    <img src="https://s.w.org/images/core/emoji/17.0.2/svg/1f1fa-1f1f8.svg" alt="" loading="lazy" decoding="async">
                    <span aria-hidden="true">↔</span>
                    <img src="https://s.w.org/images/core/emoji/17.0.2/svg/1f1f3-1f1ec.svg" alt="" loading="lazy" decoding="async">
                </span>
                <h3>USA ↔ Nigeria Air &amp; Ocean</h3>
                <p>Shop-and-ship consolidation from Houston, New York and Atlanta to Nigeria, alongside RoRo vehicle shipping, FCL/LCL containers and agro-exports.</p>
            </article>
            <article class="corridor-card reveal">
                <span class="corridor-flags" aria-label="Canada to Nigeria and global destinations">
                    <img src="https://s.w.org/images/core/emoji/17.0.2/svg/1f1e8-1f1e6.svg" alt="" loading="lazy" decoding="async">
                    <span aria-hidden="true">↔</span>
                    <img src="https://s.w.org/images/core/emoji/17.0.2/svg/1f1f3-1f1ec.svg" alt="" loading="lazy" decoding="async">
                </span>
                <h3>Canada ↔ Nigeria &amp; Global</h3>
                <p>Door-to-door air cargo between Toronto, Calgary, Vancouver and Nigerian cities, with transatlantic connections to the UK and USA.</p>
            </article>
            <article class="corridor-card reveal">
                <span class="corridor-flags" aria-hidden="true"><img class="corridor-globe" src="https://s.w.org/images/core/emoji/17.0.2/svg/1f310.svg" alt="" loading="lazy" decoding="async"></span>
                <h3>China, UAE, Europe &amp; 120+ Countries</h3>
                <p>End-to-end procurement logistics, supplier pickup and cross-trade freight forwarding across Asia, the Middle East, Europe and Africa.</p>
            </article>
        </div>
    </div>
</section>

<section class="feature-band" id="why-us">
    <div class="container feature-grid">
        <div class="feature-image reveal"><img src="https://images.unsplash.com/photo-1672552226669-f6c3041972ea?auto=format&fit=crop&w=1200&q=85" alt="A warehouse stocked with boxes ready for logistics and fulfillment"></div>
        <div class="feature-copy reveal">
            <span class="eyebrow eyebrow-light">The EP approach</span>
            <h2>Clear communication. Thoughtful coordination. <em>Business in motion.</em></h2>
            <p>We believe logistics should feel organised and understandable. Our approach puts your requirements first, with attention to communication, planning and service.</p>
            <ul class="check-list">
                <li><i class="fa-solid fa-check"></i> Solutions shaped around your shipment</li>
                <li><i class="fa-solid fa-check"></i> A customer-focused approach</li>
                <li><i class="fa-solid fa-check"></i> Clear communication at every stage</li>
            </ul>
            <a class="button button-gold" href="{{ route('about') }}">More about us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="locations-section section" id="locations">
    <div class="container">
        <div class="section-heading section-heading-center reveal">
            <span class="eyebrow">Visit or call us</span>
            <h2>Local teams. <em>Global reach.</em></h2>
            <p>Find EP Global Logistics in Lagos and Ibadan, or call us to discuss your shipment.</p>
        </div>
        <div class="location-grid">
            <article class="location-card reveal">
                <span class="location-marker" aria-hidden="true"></span>
                <div><span class="eyebrow">Lagos</span><h3>Lagos Address</h3><address>House 20, 321 Road, E Close, Festac Town, Lagos 102102.</address></div>
            </article>
            <article class="location-card reveal">
                <span class="location-marker" aria-hidden="true"></span>
                <div><span class="eyebrow">Ibadan</span><h3>Ibadan Address</h3><address>8 Oladimeji Street, Ventenary Junction, Mokola-Sango Road, Ibadan.</address></div>
            </article>
        </div>
        <a class="location-contact reveal" href="tel:+2347070618000"><span><small>Contact our team</small><strong>07070618000</strong></span><span class="location-call-icon" aria-hidden="true">↗</span></a>
    </div>
</section>

<section class="section process-section">
    <div class="container">
        <div class="section-heading section-heading-center reveal">
            <span class="eyebrow">How it works</span><h2>A straightforward path <em>from enquiry to delivery.</em></h2>
        </div>
        <div class="process-steps">
            <div class="process-step reveal"><b>01</b><span><i class="fa-solid fa-clipboard-list"></i></span><h3>Share your needs</h3><p>Tell us about your cargo, origin, destination and timeline.</p></div>
            <div class="process-step reveal"><b>02</b><span><i class="fa-solid fa-comments"></i></span><h3>Discuss options</h3><p>We discuss suitable logistics arrangements for your shipment.</p></div>
            <div class="process-step reveal"><b>03</b><span><i class="fa-solid fa-boxes-packing"></i></span><h3>Coordinate</h3><p>We work with you on the agreed shipment arrangements.</p></div>
            <div class="process-step reveal"><b>04</b><span><i class="fa-solid fa-location-dot"></i></span><h3>Stay connected</h3><p>Keep in touch with our team for shipment-related updates.</p></div>
        </div>
    </div>
</section>

<section class="closing-cta">
    <div class="container closing-cta-inner reveal">
        <div><span class="eyebrow eyebrow-light">Let's move forward</span><h2>Have a shipment in mind?</h2><p>Tell us what you need to move. Let's start the conversation.</p></div>
        <a class="button button-gold" href="{{ route('contact') }}">Talk to our team <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>
@endsection
