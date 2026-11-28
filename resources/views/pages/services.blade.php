@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cyclehaus offers self-serve wash/dry, drop-off fluff-and-fold, comforter specialty loads, commercial linen accounts, soap retail, and loyalty card top-ups across Inner SE Portland.</p>
        <div class="grid-3">
            @foreach([
                ['self-serve-wash','Self-Serve Wash & Dry','https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=1600&q=80'],
                ['wash-dry-fold','Wash Dry Fold Drop-Off','https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=1600&q=80'],
                ['comforter-specialty','Comforter Specialty Load','https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?auto=format&fit=crop&w=1600&q=80'],
                ['commercial-linen','Commercial Linen Account','https://images.unsplash.com/photo-1582735689369-4fe89db7114c?auto=format&fit=crop&w=1600&q=80'],
                ['soap-retail','Soap & Softener Retail','https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1600&q=80'],
                ['loyalty-card','Loyalty Card Top-Up','https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1600&q=80'],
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
