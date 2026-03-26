@extends('layouts.app')

@section('title', 'Services - Mon Site Web')
@section('banner')
    @section('banner-title', 'Nos Services')
    @section('banner-subtitle', 'Des solutions adaptées à tous vos besoins')
@endsection

@section('content')
    <section class="services-intro">
        <p>Découvrez l'ensemble des services que nous proposons pour vous accompagner dans votre transformation digitale.</p>
    </section>

    <section class="services-detailed">
        <div class="services-detailed-grid">
            @foreach($services as $service)
                <div class="service-detailed-card">
                    <h3>{{ $service['nom'] }}</h3>
                    <p class="service-description">{{ $service['description'] }}</p>
                    <div class="service-meta">
                        <span class="service-price"><i class="fas fa-tag"></i> {{ $service['prix'] }}</span>
                        <span class="service-duration"><i class="fas fa-clock"></i> {{ $service['duree'] }}</span>
                    </div>
                    <button class="btn btn-primary btn-demand">Demander un devis</button>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Section Processus -->
    <section class="process">
        <h2>Notre processus de travail</h2>
        <div class="process-steps">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Analyse des besoins</h3>
                <p>Nous étudions votre projet et vos objectifs</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h3>Proposition</h3>
                <p>Nous vous présentons une solution adaptée</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h3>Développement</h3>
                <p>Nous réalisons votre projet avec soin</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <h3>Livraison & Support</h3>
                <p>Nous vous accompagnons après la livraison</p>
            </div>
        </div>
    </section>

    <!-- Section FAQ rapide -->
    <section class="services-faq">
        <h2>Questions fréquentes</h2>
        <div class="faq-grid">
            <div class="faq-item">
                <h3>Comment sont calculés vos tarifs ?</h3>
                <p>Nos tarifs sont établis en fonction de la complexité du projet, du temps estimé et des ressources nécessaires.</p>
            </div>
            <div class="faq-item">
                <h3>Proposez-vous des forfaits ?</h3>
                <p>Oui, nous proposons différents forfaits adaptés aux besoins des TPE, PME et grandes entreprises.</p>
            </div>
            <div class="faq-item">
                <h3>Quel est le délai moyen de livraison ?</h3>
                <p>Les délais varient selon les projets, mais nous nous engageons à respecter le calendrier convenu.</p>
            </div>
        </div>
        <div class="faq-more">
            <a href="{{ route('faq') }}" class="btn-link">Voir toutes les questions →</a>
        </div>
    </section>
@endsection