@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aislerun provides booth briefs, freight-match desks, lodging stacks, kit routing, aisle logistics, and show-week support across Las Vegas trade-show corridors.</p>
        <div class="grid-3">
            @foreach([
                ['booth-brief','Booth Brief','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
                ['freight-match-desk','Freight Match Desk','https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-stack','Lodging Stack','https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1600&q=80'],
                ['kit-routing','Kit Routing','https://images.unsplash.com/photo-1449844908441-8829872d2607?auto=format&fit=crop&w=1600&q=80'],
                ['aisle-logistics','Aisle Logistics','https://images.unsplash.com/photo-1459257868276-5e65389e2722?auto=format&fit=crop&w=1600&q=80'],
                ['show-week-support','Show-Week Support','https://images.unsplash.com/photo-1492725764893-90b379c2b6e0?auto=format&fit=crop&w=1600&q=80'],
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
