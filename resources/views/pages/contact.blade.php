@extends('layouts.app')
@section('title', 'Contact Us')
@section('description', 'Contact EP Logistics Global to discuss your freight and logistics requirements.')

@section('content')
<section class="page-hero page-hero-contact">
    <div class="container page-hero-content reveal">
        <span class="eyebrow">Contact our team</span>
        <h1>Let's move your <em>business forward.</em></h1>
        <p>Have a shipment to move or a logistics question? Start a conversation with EP Logistics Global.</p>
    </div>
</section>

<section class="section contact-section">
    <div class="container contact-grid">
        <div class="contact-information reveal">
            <span class="eyebrow">Get in touch</span>
            <h2>We'd be glad to hear <em>from you.</em></h2>
            <p>Call our team or visit us in Lagos or Ibadan to discuss your shipment and logistics needs.</p>
            <a class="contact-info-item contact-info-link" href="tel:+2347070618000"><span><i class="fa-solid fa-phone"></i></span><div><b>Phone</b><small>07070618000</small></div></a>
            <div class="contact-info-item"><span><i class="fa-solid fa-location-dot"></i></span><div><b>Lagos Address</b><small>House 20, 321 Road, E Close, Festac Town, Lagos 102102.</small></div></div>
            <div class="contact-info-item"><span><i class="fa-solid fa-location-dot"></i></span><div><b>Ibadan Address</b><small>8 Oladimeji Street, Ventenary Junction, Mokola-Sango Road, Ibadan.</small></div></div>
            <div class="contact-photo"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1000&q=85" alt="Professional customer service and business communication"></div>
        </div>

        <form class="contact-form reveal" name="contact" action="/thanks/" method="post" data-netlify="true" netlify-honeypot="bot-field">
            <input type="hidden" name="form-name" value="contact">
            <p class="visually-hidden"><label>Leave this field empty: <input name="bot-field" tabindex="-1" autocomplete="off"></label></p>
            <h3>Send us an enquiry</h3>
            <p>Fields marked with * are required.</p>
            <label for="name">Full name *</label><input id="name" name="name" type="text" placeholder="Your full name" required>
            <label for="email">Email address *</label><input id="email" name="email" type="email" placeholder="you@example.com" required>
            <label for="phone">Phone number</label><input id="phone" name="phone" type="tel" placeholder="Your phone number">
            <label for="service">Service of interest</label>
            <select id="service" name="service"><option value="">Select a service</option><option>Express Air Freight</option><option>Ocean &amp; Sea Freight</option><option>Road Transportation</option><option>Door-to-Door Delivery</option><option>Customs Brokerage</option><option>Procurement &amp; Shop-For-Me</option><option>E-Commerce Fulfillment</option><option>Cargo Handling</option><option>Other</option></select>
            <label for="message">How can we help? *</label><textarea id="message" name="message" rows="5" placeholder="Tell us about your shipment or enquiry..." required></textarea>
            <button class="button form-submit" type="submit">Send enquiry <i class="fa-solid fa-arrow-right"></i></button>
            <small class="form-note">Send your enquiry and our team will follow up with you.</small>
        </form>
    </div>
</section>
@endsection
