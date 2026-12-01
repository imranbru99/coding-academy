@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Byteforge offers Bootcamp Admissions, Full-Stack Bootcamp Tracks, Pair Programming Labs, Portfolio Review Desk, Career Services & Registrar, and Continuing Developer Education pathways across Austin, Round Rock, Cedar Park, Pflugerville & Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['bootcamp-admissions','Bootcamp Admissions','https://images.unsplash.com/photo-1461742473134-9a416aa8ef78?auto=format&fit=crop&w=1600&q=80'],
                ['full-stack-bootcamp-tracks','Full-Stack Bootcamp Tracks','https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&q=80'],
                ['pair-programming-labs','Pair Programming Labs','https://images.unsplash.com/photo-1516321318783-628bcbbe84da?auto=format&fit=crop&w=1600&q=80'],
                ['portfolio-review-desk','Portfolio Review Desk','https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1600&q=80'],
                ['career-services-registrar','Career Services & Registrar','https://images.unsplash.com/photo-1504639724440-0c1bccb8ee78?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-developer-education','Continuing Developer Education','https://images.unsplash.com/photo-1517694786155-6b769f79e6bb?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
