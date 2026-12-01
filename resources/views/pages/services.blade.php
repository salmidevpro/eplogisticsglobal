@extends('layouts.app')
@section('title', 'Our Services')
@section('description', 'Explore air freight, sea freight, road transportation and cargo logistics services.')

@section('content')
<section class="page-hero page-hero-services">
    <div class="container page-hero-content reveal">
        <span class="eyebrow">Our services</span>
        <h1>Moving goods with <em>the right solutions.</em></h1>
        <p>Explore logistics service options for different cargo types, routes and business requirements.</p>
        <a class="button" href="{{ route('contact') }}">Request a quote <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading reveal"><span class="eyebrow">What we offer</span><h2>Logistics services designed <em>around your journey.</em></h2><p>Tell us what you need to move and our team can discuss the appropriate service options with you.</p></div>

        <div class="service-detail-list">
            <article class="service-detail reveal" id="air-freight">
                <div class="service-detail-image"><img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1100&q=85" alt="Aircraft flying through the sky"></div>
                <div class="service-detail-copy"><span class="service-icon"><i class="fa-solid fa-plane"></i></span><span class="eyebrow">01 / Air cargo</span><h2>Express Air Freight</h2><p>Priority airport-to-airport and door-to-door air cargo across Nigeria, the UK, USA and Canada, with weekly departures and rapid customs clearance.</p><a class="text-link" href="{{ route('contact') }}">Enquire about air freight <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-detail service-detail-reverse reveal" id="sea-freight">
                <div class="service-detail-image"><img src="https://images.unsplash.com/photo-1769144256207-bc4bb75b29db?auto=format&fit=crop&w=1100&q=85" alt="Cargo ship carrying shipping containers"></div>
                <div class="service-detail-copy"><span class="service-icon"><i class="fa-solid fa-ship"></i></span><span class="eyebrow">02 / Ocean cargo</span><h2>Ocean &amp; Sea Freight</h2><p>Cost-effective Full Container Load (FCL), Less-than-Container Load (LCL) and RoRo vehicle shipping for heavy machinery and bulk cargo.</p><a class="text-link" href="{{ route('contact') }}">Enquire about sea freight <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-detail reveal" id="road-transport">
                <div class="service-detail-image"><img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1100&q=85" alt="Heavy goods truck on a highway"></div>
                <div class="service-detail-copy"><span class="service-icon"><i class="fa-solid fa-truck-fast"></i></span><span class="eyebrow">03 / Ground transport</span><h2>Road Transportation</h2><p>Road transportation supports the movement of goods between locations and can form an important part of a wider logistics plan.</p><a class="text-link" href="{{ route('contact') }}">Enquire about road transport <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-detail service-detail-reverse reveal" id="cargo">
                <div class="service-detail-image"><img src="https://images.unsplash.com/photo-1668786710595-afc9d92f304e?auto=format&fit=crop&w=1100&q=85" alt="Forklift operator handling cargo inside a warehouse" loading="lazy" decoding="async"></div>
                <div class="service-detail-copy"><span class="service-icon"><i class="fa-solid fa-boxes-stacked"></i></span><span class="eyebrow">04 / Cargo support</span><h2>Cargo Handling & Coordination</h2><p>We can discuss cargo handling and shipment coordination requirements based on your goods, route and preferred logistics arrangement.</p><a class="text-link" href="{{ route('contact') }}">Discuss your cargo <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-detail reveal" id="door-to-door">
                <div class="service-detail-image"><img src="https://images.unsplash.com/photo-1758523670564-d1d6a734dc0b?auto=format&fit=crop&w=1100&q=85" alt="Courier handing a parcel to customers at their front door" loading="lazy" decoding="async"></div>
                <div class="service-detail-copy"><span class="service-icon"><i class="fa-solid fa-truck-fast"></i></span><span class="eyebrow">05 / Delivery</span><h2>Door-to-Door Delivery</h2><p>We pick up from your doorstep in London, Houston, Toronto or Lagos and deliver directly to your recipient's address anywhere in the world.</p><a class="text-link" href="{{ route('contact') }}">Arrange a delivery <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-detail service-detail-reverse reveal" id="customs">
                <div class="service-detail-image"><img src="https://images.unsplash.com/photo-1672552226669-f6c3041972ea?auto=format&fit=crop&w=1100&q=85" alt="Warehouse cargo prepared for international shipping"></div>
                <div class="service-detail-copy"><span class="service-icon"><i class="fa-solid fa-file-shield"></i></span><span class="eyebrow">06 / Clearance</span><h2>Customs Brokerage</h2><p>Licensed customs clearance specialists in Nigeria, the UK, US and Canada support compliant documentation, tariff optimization and avoiding demurrage.</p><a class="text-link" href="{{ route('contact') }}">Discuss customs clearance <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-detail reveal" id="procurement">
                <div class="service-detail-image"><img src="https://images.unsplash.com/photo-1749244768351-2726dc23d26c?auto=format&fit=crop&w=1100&q=85" alt="Warehouse shelves holding goods for shipment"></div>
                <div class="service-detail-copy"><span class="service-icon"><i class="fa-solid fa-cart-shopping"></i></span><span class="eyebrow">07 / Procurement</span><h2>Procurement &amp; Shop-For-Me</h2><p>Buy from Amazon, eBay, UK high-street brands or US suppliers using our local warehouse addresses. We consolidate, repackage and ship your purchases.</p><a class="text-link" href="{{ route('contact') }}">Ask about shop-for-me <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
            <article class="service-detail service-detail-reverse reveal" id="fulfillment">
                <div class="service-detail-image"><img src="https://images.unsplash.com/photo-1755599604342-186a96a57570?auto=format&fit=crop&w=1100&q=85" alt="Warehouse team packing boxes for e-commerce orders" loading="lazy" decoding="async"></div>
                <div class="service-detail-copy"><span class="service-icon"><i class="fa-solid fa-boxes-stacked"></i></span><span class="eyebrow">08 / E-commerce</span><h2>E-Commerce Fulfillment</h2><p>Warehousing, inventory management and international last-mile distribution tailored for cross-border merchants and global brands.</p><a class="text-link" href="{{ route('contact') }}">Plan your fulfillment <i class="fa-solid fa-arrow-right"></i></a></div>
            </article>
        </div>
    </div>
</section>

<section class="closing-cta"><div class="container closing-cta-inner"><div><span class="eyebrow eyebrow-light">Need a logistics partner?</span><h2>Let's discuss your next shipment.</h2><p>Share your requirements and start planning your shipment.</p></div><a class="button button-gold" href="{{ route('contact') }}">Request a quote <i class="fa-solid fa-arrow-right"></i></a></div></section>
@endsection
