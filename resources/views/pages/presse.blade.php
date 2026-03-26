@extends('layouts.app')

@section('title', 'Presse - Mon Site Web')
@section('banner')
    @section('banner-title', 'Espace Presse')
    @section('banner-subtitle', 'Nos actualités et communiqués')
@endsection

@section('content')
    <section class="press-contacts">
        <h2>Contact presse</h2>
        <p>Pour toute demande presse, contactez :</p>
        <ul>
            <li><i class="fas fa-envelope"></i> presse@monsite.com</li>
            <li><i class="fas fa-phone"></i> +33 1 23 45 67 88</li>
        </ul>
    </section>

    <section class="press-releases">
        <h2>Communiqués de presse</h2>
        @foreach($communiques as $communique)
            <div class="press-item">
                <span class="press-date">{{ \Carbon\Carbon::parse($communique['date'])->format('d/m/Y') }}</span>
                <h3>{{ $communique['titre'] }}</h3>
                <p>{{ $communique['description'] }}</p>
                <a href="#" class="btn-link">Télécharger le PDF →</a>
            </div>
        @endforeach
    </section>

    <section class="press-kit">
        <h2>Kit presse</h2>
        <p>Téléchargez notre kit presse (logos, photos, charte graphique)</p>
        <a href="#" class="btn btn-primary">Télécharger le kit presse (ZIP, 50 Mo)</a>
    </section>

    <section class="media-mentions">
        <h2>Ils parlent de nous</h2>
        <div class="mentions-grid">
            <div class="mention">
                <img src="https://via.placeholder.com/150x50" alt="Media 1">
            </div>
            <div class="mention">
                <img src="https://via.placeholder.com/150x50" alt="Media 2">
            </div>
            <div class="mention">
                <img src="https://via.placeholder.com/150x50" alt="Media 3">
            </div>
        </div>
    </section>
@endsection