@extends('layouts.app')

@section('title', 'À propos - Mon Site Web')
@section('banner')
    @section('banner-title', 'À propos de nous')
    @section('banner-subtitle', 'Découvrez notre histoire, notre mission et notre équipe')
@endsection

@section('content')
    <!-- Section Histoire -->
    <section class="about-story">
        <div class="story-content">
            <h2>Notre Histoire</h2>
            <p>{{ $histoire }}</p>
        </div>
    </section>

    <!-- Section Mission & Vision -->
    <section class="mission-vision">
        <div class="mission-box">
            <h3>Notre Mission</h3>
            <p>{{ $mission }}</p>
        </div>
        <div class="vision-box">
            <h3>Notre Vision</h3>
            <p>{{ $vision }}</p>
        </div>
    </section>

    <!-- Section Valeurs -->
    <section class="values">
        <h2>Nos Valeurs</h2>
        <div class="values-grid">
            @foreach($valeurs as $valeur)
                <div class="value-card">
                    <h3>{{ $valeur }}</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Section Équipe -->
    <section class="team">
        <h2>Notre Équipe</h2>
        <div class="team-grid">
            @foreach($equipe as $membre)
                <div class="team-card">
                    <img src="https://via.placeholder.com/200x200" alt="{{ $membre['nom'] }}">
                    <h3>{{ $membre['nom'] }}</h3>
                    <p class="team-position">{{ $membre['poste'] }}</p>
                    <p class="team-bio">{{ $membre['bio'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection