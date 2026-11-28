@extends('layouts.app')

@section('title', 'Kineticfield Sports Medicine')
@section('meta_description', 'Injury assessment, bracing, and return-to-play plans for Boulder athletes — clearance criteria written down, not guessed on game day.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Kineticfield<br>Sports Medicine</h1>
        <p>Injury assessment, bracing, and return-to-play plans for Boulder athletes — clearance criteria written down, not guessed on game day.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an injury consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View sports medicine services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kineticfield provides sports injury consults, ultrasound-guided assessments, bracing, joint injections, concussion pathways, and return-to-play planning across Boulder County.</p>
        <div class="grid-3">
            @foreach([
                ['injury-consult','Injury Consult','Same-week sports assessments.','https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1600&q=80'],
                ['bracing-fit','Bracing Fit','Sized braces tracked in inventory.','https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80'],
                ['return-to-play','Return-to-Play Plan','Clearance criteria coaches can use.','https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Boulder athletes choose Kineticfield</h2>
        <p class="lede">Sports medicine that documents clearance criteria — so coaches, PTs, and athletes share one plan.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Return-to-play clarity</h3>
                <p>We write stage criteria before rushing athletes back to load.</p>
            </div>
            <div class="panel">
                <h3>Same-week injury clinics</h3>
                <p>Saturday mornings catch weekend injuries before Monday worsens them.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bracing stock</h3>
                <p>Braces, tape, and injectables track with invoices for transparent care.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Kineticfield ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>33</strong> Active athletes</div>
                    <div class="metric"><strong>$156k</strong> Pipeline</div>
                    <div class="metric"><strong>42</strong> Brace kits</div>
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
