@extends('layouts.app')
@section('title', 'Track Shipment')
@section('description', 'Request an update on an EP Global Logistics shipment.')

@section('content')
<section class="tracking-page">
    <div class="tracking-backdrop" aria-hidden="true"></div>
    <div class="container tracking-layout">
        <div class="tracking-copy reveal">
            <span class="eyebrow eyebrow-light">Shipment visibility</span>
            <h1>Every shipment has a story. <em>Follow yours.</em></h1>
            <p>Enter your consignment or tracking number and our team will help you get the latest update.</p>
            <div class="tracking-points">
                <span><i aria-hidden="true">▦</i> Air, sea and road cargo</span>
                <span><i aria-hidden="true">◉</i> Support from our logistics team</span>
            </div>
        </div>

        <div class="tracking-panel reveal">
            <span class="tracking-panel-icon" aria-hidden="true">◎</span>
            <h2>Track a shipment</h2>
            <p>Have your tracking number ready? Enter it below.</p>
            <form action="{{ route('track') }}" method="get" class="tracking-form">
                <label for="tracking-code">Tracking or consignment number</label>
                <div class="tracking-input-wrap">
                    <i aria-hidden="true">#</i>
                    <input id="tracking-code" name="code" type="text" placeholder="e.g. EPGL-123456" maxlength="60" required>
                </div>
                <button class="button" type="submit">Request tracking update <span aria-hidden="true">→</span></button>
            </form>
            <div class="tracking-response" role="status" aria-live="polite" hidden>
                <i aria-hidden="true">i</i>
                <p><strong>We have your reference: <span data-tracking-code></span></strong><br>Online carrier status is not connected yet. Contact our team with this number and we’ll help you check the latest update.</p>
                <a href="{{ route('contact') }}">Contact our team <span aria-hidden="true">→</span></a>
            </div>
            <p class="tracking-help" data-tracking-help>Need help finding your number? <a href="{{ route('contact') }}">Talk to our team</a>.</p>
        </div>
    </div>
</section>

<section class="tracking-steps section">
    <div class="container">
        <div class="section-heading section-heading-center reveal">
            <span class="eyebrow">We keep you moving</span>
            <h2>Tracking support, <em>made simple.</em></h2>
            <p>Share your shipment reference and our team can help with the next update.</p>
        </div>
        <div class="tracking-step-grid">
            <article class="tracking-step reveal"><b>01</b><span aria-hidden="true">#</span><h3>Enter your reference</h3><p>Use the tracking or consignment number shared with you.</p></article>
            <article class="tracking-step reveal"><b>02</b><span aria-hidden="true">↗</span><h3>Contact our team</h3><p>Send us the reference so we can help check your shipment.</p></article>
            <article class="tracking-step reveal"><b>03</b><span aria-hidden="true">→</span><h3>Get an update</h3><p>Our team will guide you with the shipment information available.</p></article>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const code = new URLSearchParams(window.location.search).get('code')?.trim().slice(0, 60);

        if (!code) {
            return;
        }

        document.querySelector('#tracking-code').value = code;
        document.querySelector('[data-tracking-code]').textContent = code;
        document.querySelector('.tracking-response').hidden = false;
        document.querySelector('[data-tracking-help]').hidden = true;
    });
</script>
@endpush
@endsection
