@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Zhongforge offers Mandarin Skills Diagnostic, DSE Math Coaching, Classical Chinese Block, Connaught Homework Lab, Trilingual Learner Cohort, and Head Teacher Progress Review across Hong Kong, Central, Wan Chai, Kowloon & New Territories.</p>
        <div class="grid-3">
            @foreach([
                ['mandarin-skills-diagnostic','Mandarin Skills Diagnostic','https://images.unsplash.com/photo-1523054095088-730842fa8617?auto=format&fit=crop&w=1600&q=80'],
                ['dse-math-coaching','DSE Math Coaching','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['classical-chinese-block','Classical Chinese Block','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['connaught-homework-lab','Connaught Homework Lab','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['trilingual-learner-cohort','Trilingual Learner Cohort','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['head-teacher-progress-review','Head Teacher Progress Review','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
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
