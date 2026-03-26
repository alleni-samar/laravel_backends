@extends('layouts.app')

@section('title', 'Carrières - Mon Site Web')
@section('banner')
    @section('banner-title', 'Carrières')
    @section('banner-subtitle', 'Rejoignez une équipe passionnée')
@endsection

@section('content')
    <section class="careers-intro">
        <p>Vous êtes passionné par le web et vous cherchez à donner du sens à votre carrière ? Rejoignez-nous !</p>
    </section>

    <section class="why-join">
        <h2>Pourquoi nous rejoindre ?</h2>
        <div class="benefits-grid">
            <div class="benefit">
                <i class="fas fa-laptop-house"></i>
                <h3>Télétravail partiel</h3>
                <p>2 jours de télétravail par semaine</p>
            </div>
            <div class="benefit">
                <i class="fas fa-chart-line"></i>
                <h3>Évolution</h3>
                <p>Des perspectives d'évolution claires</p>
            </div>
            <div class="benefit">
                <i class="fas fa-graduation-cap"></i>
                <h3>Formation</h3>
                <p>Budget formation annuel</p>
            </div>
            <div class="benefit">
                <i class="fas fa-umbrella-beach"></i>
                <h3>Congés</h3>
                <p>8 semaines de congés par an</p>
            </div>
        </div>
    </section>

    <section class="job-offers">
        <h2>Offres d'emploi</h2>
        @foreach($offres as $offre)
            <div class="job-card">
                <div class="job-header">
                    <h3>{{ $offre['titre'] }}</h3>
                    <span class="job-type">{{ $offre['type'] }}</span>
                </div>
                <p class="job-location"><i class="fas fa-map-marker-alt"></i> {{ $offre['lieu'] }}</p>
                <p class="job-description">{{ $offre['description'] }}</p>
                <button class="btn btn-secondary btn-apply">Postuler</button>
            </div>
        @endforeach
    </section>

    <section class="candidature-spontanee">
        <h2>Candidature spontanée</h2>
        <p>Vous ne trouvez pas l'offre qui vous correspond ? Envoyez-nous votre candidature spontanée !</p>
        <button class="btn btn-primary">Envoyer ma candidature</button>
    </section>
@endsection