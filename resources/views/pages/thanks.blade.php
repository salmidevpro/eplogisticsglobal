@extends('layouts.app')
@section('title', 'Enquiry Received')
@section('description', 'Your enquiry has been sent to EP Global Logistics.')

@section('content')
<section class="page-hero page-hero-contact">
    <div class="container page-hero-content reveal">
        <span class="eyebrow">Thank you</span>
        <h1>Your enquiry is <em>on its way.</em></h1>
        <p>Thank you for contacting EP Global Logistics. Our team will follow up with you soon.</p>
        <a class="button" href="{{ route('home') }}">Back to home <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
</section>
@endsection
