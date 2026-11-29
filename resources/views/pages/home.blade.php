@extends('layouts.app')

@section('title', 'Aislerun Trade Travel')
@section('meta_description', 'Las Vegas trade-show travel with booth boards, freight windows, and lodging holds on one chart - not a text that loses the next load-in slot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Aislerun<br>Trade Travel</h1>
        <p>Las Vegas trade-show travel with booth boards, freight windows, and lodging holds on one chart - not a text that loses the next load-in slot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan trade show travel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse exhibitor services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aislerun provides booth briefs, freight-match desks, lodging stacks, kit routing, aisle logistics, and show-week support across Las Vegas trade-show corridors.</p>
        <div class="grid-3">
            @foreach([
                ['booth-brief','Booth Brief','Hall and booth size captured first.','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
                ['freight-match-desk','Freight Match Desk','Crate notes before tickets.','https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-stack','Lodging Stack','Rooms through last sweep.','https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Las Vegas exhibitors choose Aislerun</h2>
        <p class="lede">A trade show travel agency that treats booth briefs, freight desks, and lodging logistics as one continuum exhibitors can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Booth boards that stick</h3>
                <p>Freight and rooms live with the show.</p>
            </div>
            <div class="panel">
                <h3>Freight windows that do not drift</h3>
                <p>Lodging holds sit beside hall maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run show ops</h3>
                <p>Shows, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Aislerun ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>58</strong> Shows in pipeline</div>
                    <div class="metric"><strong>$840k</strong> Booking pipeline</div>
                    <div class="metric"><strong>24</strong> Open brief slots</div>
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
