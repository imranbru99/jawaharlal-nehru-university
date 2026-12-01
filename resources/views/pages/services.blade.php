@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jnuspans offers Capital Scholar Skills Diagnostic, Policy Methods Coaching, Archival Review Block, Mehrauli Road Lab Studio, Graduate NCR Cohort, and Faculty Progress Review across New Delhi, South Delhi, Gurgaon, Noida & NCR.</p>
        <div class="grid-3">
            @foreach([
                ['capital-scholar-skills-diagnostic','Capital Scholar Skills Diagnostic','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['policy-methods-coaching','Policy Methods Coaching','https://images.unsplash.com/photo-1486406146926-c627a92a1adb?auto=format&fit=crop&w=1600&q=80'],
                ['archival-review-block','Archival Review Block','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['mehrauli-road-lab-studio','Mehrauli Road Lab Studio','https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-ncr-cohort','Graduate NCR Cohort','https://images.unsplash.com/photo-1528164343709-0636f72af76f?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
