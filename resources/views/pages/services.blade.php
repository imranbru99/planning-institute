@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Planinstwell offers Urban Planning Skills Diagnostic, Quantitative Methods Coaching, Policy Analysis Writing Block, Orange Ave Study Lab, Planning Professional Cohort, and Program Director Progress Review across Orlando, Winter Park, Kissimmee, Lake Nona & Greater Orlando.</p>
        <div class="grid-3">
            @foreach([
                ['urban-planning-skills-diagnostic','Urban Planning Skills Diagnostic','https://images.unsplash.com/photo-1486401973498-56e7df67e63f?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-methods-coaching','Quantitative Methods Coaching','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['policy-analysis-writing-block','Policy Analysis Writing Block','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['orange-ave-study-lab','Orange Ave Study Lab','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['planning-professional-cohort','Planning Professional Cohort','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['program-director-progress-review','Program Director Progress Review','https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80'],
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
