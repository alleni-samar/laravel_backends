@extends('layouts.app')

@section('title', 'Équipe - Mon Site Web')
@section('banner')
    @section('banner-title', 'Notre Équipe')
    @section('banner-subtitle', 'Les talents qui font notre différence')
@endsection

@section('content')
    <section class="team-intro">
        <p>Notre équipe est composée de passionnés du web, experts dans leurs domaines respectifs.</p>
    </section>

    <section class="team-full-grid">
        @foreach($membres as $membre)
            <div class="team-member-card">
                <img src="https://via.placeholder.com/250x250" alt="{{ $membre['nom'] }}">
                <h3>{{ $membre['nom'] }}</h3>
                <p class="member-position">{{ $membre['poste'] }}</p>
                <p class="member-bio">{{ $membre['bio'] }}</p>
                <div class="member-contact">
                    <a href="mailto:{{ $membre['email'] }}"><i class="fas fa-envelope"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        @endforeach
    </section>

    <section class="join-team">
        <h2>Vous voulez rejoindre l'équipe ?</h2>
        <p>Nous sommes toujours à la recherche de talents passionnés</p>
        <a href="{{ route('carrieres') }}" class="btn btn-primary">Voir nos offres</a>
    </section>
@endsection