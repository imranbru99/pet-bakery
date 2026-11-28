@extends('layouts.app')

@section('title', 'Crumbtail Bakery')
@section('meta_description', 'Pet-safe cookies, pupcakes, and custom celebration cakes for Boulder dogs and cats — recipes, allergens, and wholesale trays tracked from mix to counter.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Crumbtail<br>Bakery</h1>
        <p>Pet-safe cookies, pupcakes, and custom celebration cakes for Boulder dogs and cats — recipes, allergens, and wholesale trays tracked from mix to counter.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order treats</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse bakery menus</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Crumbtail bakes dog cookies, cat treats, custom pupcakes, subscription boxes, wholesale trays, and party catering packs across Boulder County.</p>
        <div class="grid-3">
            @foreach([
                ['dog-cookies','Dog Cookies','Fresh small-batch assortments.','https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1600&q=80'],
                ['custom-cake','Custom Cakes','Birthdays and adoption celebrations.','https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-tray','Wholesale Trays','Cafe-ready trays with lot labels.','https://images.unsplash.com/photo-1589924691995-400dc9dac9cb?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Boulder chooses Crumbtail</h2>
        <p class="lede">A Pearl Street bakery that treats ingredient clarity and birthday timelines as seriously as frosting swirls.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Pet-safe recipes</h3>
                <p>No xylitol, clear allergen notes, and recipes matched to common sensitivities.</p>
            </div>
            <div class="panel">
                <h3>Celebration ready</h3>
                <p>Custom cakes for birthdays and adoptions with pickup windows you can trust.</p>
            </div>
            <div class="panel">
                <h3>ERP-run kitchen</h3>
                <p>Batches, inventory, and wholesale orders stay visible for bakers and front counter.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Crumbtail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open orders</div>
                    <div class="metric"><strong>$61k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Batch trays</div>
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
