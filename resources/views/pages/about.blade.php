@extends('layouts.app')
@section('title', 'About Us')
@section('description', 'Learn about EP Logistics Global and our customer-focused approach to international logistics.')

@section('content')
<section class="about-hero">
    <div class="about-hero-backdrop" aria-hidden="true"></div>
    <div class="container about-hero-inner">
        <div class="about-hero-copy reveal">
            <span class="eyebrow"><span></span> About EP Global Logistics</span>
            <h1>Moving goods.<br><em>Connecting people.</em></h1>
            <p>We make cross-border shipping feel clear and coordinated, with responsive logistics support connecting Nigeria to the world.</p>
            <div class="hero-actions">
                <a class="button button-gold" href="{{ route('services') }}">Explore our services <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                <a class="button button-outline about-hero-outline" href="{{ route('contact') }}">Talk to our team</a>
            </div>
        </div>
        <div class="about-hero-note reveal" aria-label="Our logistics network">
            <span class="about-note-mark" aria-hidden="true">EP</span>
            <div><small>Moving with purpose</small><strong>Lagos &amp; Ibadan<br>to global destinations</strong></div>
            <span class="about-note-route" aria-hidden="true">✈ <i></i> ●</span>
        </div>
        <a class="about-scroll" href="#our-story"><span></span> Our story</a>
    </div>
</section>

<section class="section about-story-section" id="our-story">
    <div class="container about-story">
        <div class="about-story-image reveal">
            <img src="https://images.unsplash.com/photo-1769144256207-bc4bb75b29db?auto=format&fit=crop&w=1200&q=85" alt="Cargo ship moving freight through an international port" loading="lazy" decoding="async">
            <div class="about-image-caption"><span class="about-caption-dot"></span><span>Connected by service. Powered by care.</span></div>
            <span class="about-image-accent" aria-hidden="true"></span>
        </div>
        <div class="about-story-copy reveal">
            <span class="eyebrow">Our story</span>
            <h2>Logistics with people and purpose <em>at the centre.</em></h2>
            <p>At EP Logistics Global, we recognise that logistics is about more than transporting goods. It is about helping businesses meet commitments, serve customers and reach new opportunities.</p>
            <p>Our goal is to make logistics conversations clearer and shipment coordination more straightforward through a professional, responsive and customer-focused approach.</p>
            <a class="text-link" href="{{ route('contact') }}">Let’s move your shipment <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>

<section class="values-section section">
    <div class="container">
        <div class="section-heading section-heading-center reveal"><span class="eyebrow">What guides us</span><h2>Our values shape <em>every connection.</em></h2><p>Every shipment deserves thoughtful attention, clear updates and a team that follows through.</p></div>
        <div class="value-grid">
            <article class="value-card reveal"><span class="value-icon" aria-hidden="true"><i class="fa-regular fa-handshake"></i></span><h3>Trust</h3><p>We value honest communication and responsible service.</p></article>
            <article class="value-card reveal"><span class="value-icon" aria-hidden="true"><i class="fa-solid fa-bullseye"></i></span><h3>Commitment</h3><p>We pay attention to customer requirements and agreed expectations.</p></article>
            <article class="value-card reveal"><span class="value-icon" aria-hidden="true"><i class="fa-regular fa-lightbulb"></i></span><h3>Practical thinking</h3><p>We look for suitable, clear and considered logistics options.</p></article>
            <article class="value-card reveal"><span class="value-icon" aria-hidden="true"><i class="fa-solid fa-people-group"></i></span><h3>Partnership</h3><p>We believe good outcomes begin with understanding and collaboration.</p></article>
        </div>
    </div>
</section>

<section class="mission-section">
    <div class="container mission-grid">
        <div class="mission-card reveal"><span>Our mission</span><h2>Make logistics clearer, more coordinated and more customer-focused.</h2><i class="fa-solid fa-compass mission-watermark" aria-hidden="true"></i></div>
        <div class="mission-card mission-card-gold reveal"><span>Our vision</span><h2>Build meaningful connections that help businesses move forward.</h2><i class="fa-solid fa-earth-africa mission-watermark" aria-hidden="true"></i></div>
    </div>
</section>
@endsection
