@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Peakledger runs comprehensive executive physicals, advanced cardiometabolic labs, stress-test coordination, imaging pathways, travel-medicine add-ons, and physician summary reviews across Metro Boston.</p>
        <div class="grid-3">
            @foreach([
                ['comprehensive-executive-physical','Comprehensive Executive Physical','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-cardiometabolic-labs','Advanced Cardiometabolic Labs','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['stress-test-coordination','Stress-Test Coordination','https://images.unsplash.com/photo-1581595220892-b871a6c2b3d0?auto=format&fit=crop&w=1600&q=80'],
                ['imaging-pathway','Imaging Pathway','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
                ['travel-medicine-addon','Travel-Medicine Add-On','https://images.unsplash.com/photo-1631217868264-e5b90bb7e630?auto=format&fit=crop&w=1600&q=80'],
                ['physician-summary-review','Physician Summary Review','https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1600&q=80'],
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
