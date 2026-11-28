@extends('layouts.app')

@section('title', 'Cyclehaus Laundry')
@section('meta_description', 'Large-capacity washers, card readers, and drop-off fluff-and-fold on Hawthorne — tracked bags and machine uptime in one ops stack.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cyclehaus<br>Laundry</h1>
        <p>Large-capacity washers, card readers, and drop-off fluff-and-fold on Hawthorne — tracked bags and machine uptime in one ops stack.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book drop-off fold</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View laundry services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cyclehaus offers self-serve wash/dry, drop-off fluff-and-fold, comforter specialty loads, commercial linen accounts, soap retail, and loyalty card top-ups across Inner SE Portland.</p>
        <div class="grid-3">
            @foreach([
                ['self-serve-wash','Self-Serve Wash','Card-ready machines with posted pricing.','https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=1600&q=80'],
                ['wash-dry-fold','Wash Dry Fold','Ticketed drop-off with fold notes.','https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=1600&q=80'],
                ['commercial-linen','Commercial Linen','Recurring turns for small hospitality.','https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why neighbors pick Cyclehaus</h2>
        <p class="lede">A laundromat that keeps machines online, soap stocked, and drop-off bags labeled — not a dark row of broken dryers.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Big-load machines</h3>
                <p>Oversize washers for comforters and household resets without hotel pricing.</p>
            </div>
            <div class="panel">
                <h3>Labeled drop-off</h3>
                <p>Wash-dry-fold bags get tickets so folds return sorted, not scrambled.</p>
            </div>
            <div class="panel">
                <h3>ERP-run floor</h3>
                <p>Machine downtime, detergent stock, and commercial accounts live in one admin.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cyclehaus ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Drop-offs</div>
                    <div class="metric"><strong>$19k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Machines up</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
