@extends('layouts.app')
@section('title', 'About Us')
@section('description', 'Learn about EP Logistics Global and our customer-focused approach to logistics.')

@section('content')
<section class="page-hero page-hero-about">
    <div class="container page-hero-content reveal">
        <span class="eyebrow">About EP Logistics Global</span>
        <h1>Connecting business.<br><em>Moving possibilities.</em></h1>
        <p>We are focused on helping customers navigate the movement of goods with thoughtful logistics support.</p>
        <a class="button" href="{{ route('contact') }}">Start a conversation <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<section class="section">
    <div class="container about-story">
        <div class="about-story-image reveal"><img src="https://images.unsplash.com/photo-1769144256207-bc4bb75b29db?auto=format&fit=crop&w=1200&q=85" alt="International freight and shipping operations"></div>
        <div class="about-story-copy reveal">
            <span class="eyebrow">Our story</span>
            <h2>Logistics with people and purpose <em>at the centre.</em></h2>
            <p>At EP Logistics Global, we recognise that logistics is about more than transporting goods. It is about helping businesses meet commitments, serve customers and reach new opportunities.</p>
            <p>Our goal is to make logistics conversations clearer and shipment coordination more straightforward through a professional, responsive and customer-focused approach.</p>
        </div>
    </div>
</section>

<section class="values-section section">
    <div class="container">
        <div class="section-heading section-heading-center reveal"><span class="eyebrow">What guides us</span><h2>Our values shape <em>every connection.</em></h2></div>
        <div class="value-grid">
            <article class="value-card reveal"><i class="fa-solid fa-handshake"></i><h3>Trust</h3><p>We value honest communication and responsible service.</p></article>
            <article class="value-card reveal"><i class="fa-solid fa-bullseye"></i><h3>Commitment</h3><p>We pay attention to customer requirements and agreed expectations.</p></article>
            <article class="value-card reveal"><i class="fa-solid fa-lightbulb"></i><h3>Practical thinking</h3><p>We look for suitable, clear and considered logistics options.</p></article>
            <article class="value-card reveal"><i class="fa-solid fa-people-group"></i><h3>Partnership</h3><p>We believe good outcomes begin with understanding and collaboration.</p></article>
        </div>
    </div>
</section>

<section class="mission-section">
    <div class="container mission-grid">
        <div class="mission-card reveal"><span>Our mission</span><h2>Make logistics clearer, more coordinated and more customer-focused.</h2></div>
        <div class="mission-card mission-card-gold reveal"><span>Our vision</span><h2>Build meaningful connections that help businesses move forward.</h2></div>
    </div>
</section>
@endsection
