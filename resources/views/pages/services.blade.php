@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Harborlight provides church trip briefs, mission team desks, pilgrimage itineraries, choir and youth retreats, lodging and transport blocks, and trip-week support across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['church-trip-brief','Church Trip Brief','https://images.unsplash.com/photo-1511632765486-a01980e36a4b?auto=format&fit=crop&w=1600&q=80'],
                ['mission-team-desk','Mission Team Desk','https://images.unsplash.com/photo-1491438590914-bc09fcaaf77a?auto=format&fit=crop&w=1600&q=80'],
                ['pilgrimage-itinerary','Pilgrimage Itinerary','https://images.unsplash.com/photo-1523580494860-6f39aa4ce004?auto=format&fit=crop&w=1600&q=80'],
                ['choir-youth-retreat','Choir & Youth Retreat','https://images.unsplash.com/photo-1436077157661-51d4a7e27c4c?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-transport-block','Lodging & Transport Block','https://images.unsplash.com/photo-1517457376314-46e448be5014?auto=format&fit=crop&w=1600&q=80'],
                ['trip-week-support','Trip-Week Support','https://images.unsplash.com/photo-1478144599472-951c253f7333?auto=format&fit=crop&w=1600&q=80'],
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
