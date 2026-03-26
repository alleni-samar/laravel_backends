@extends('layouts.app')

@section('title', 'Contact - Mon Site Web')
@section('banner')
    @section('banner-title', 'Contactez-nous')
    @section('banner-subtitle', 'Nous sommes à votre écoute pour tous vos projets')
@endsection

@section('content')
    <div class="contact-layout">
        <!-- Informations de contact -->
        <section class="contact-info">
            <h2>Nos coordonnées</h2>
            
            <div class="info-cards">
                <div class="info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Adresse</h3>
                    <p>{{ $adresse }}</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-phone"></i>
                    <h3>Téléphone</h3>
                    <p>{{ $telephone }}</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Email</h3>
                    <p>{{ $email }}</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-clock"></i>
                    <h3>Horaires</h3>
                    <p>{{ $horaires }}</p>
                </div>
            </div>

            <!-- Réseaux sociaux -->
            <div class="social-contact">
                <h3>Suivez-nous</h3>
                <div class="social-links">
                    <a href="{{ $reseaux['facebook'] }}" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="{{ $reseaux['twitter'] }}" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="{{ $reseaux['linkedin'] }}" target="_blank"><i class="fab fa-linkedin"></i></a>
                    <a href="{{ $reseaux['github'] }}" target="_blank"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </section>

        <!-- Formulaire de contact -->
        <section class="contact-form">
            <h2>Envoyez-nous un message</h2>
            
            <form action="#" method="POST">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom complet *</label>
                        <input type="text" id="nom" name="nom" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="telephone">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone">
                    </div>
                    
                    <div class="form-group">
                        <label for="sujet">Sujet *</label>
                        <select id="sujet" name="sujet" required>
                            <option value="">Choisissez un sujet</option>
                            <option value="devis">Demande de devis</option>
                            <option value="info">Demande d'information</option>
                            <option value="support">Support technique</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="6" required></textarea>
                </div>
                
                <div class="form-group checkbox">
                    <input type="checkbox" id="rgpd" name="rgpd" required>
                    <label for="rgpd">J'accepte la politique de confidentialité *</label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-submit">
                    Envoyer le message <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </section>
    </div>

    <!-- Carte -->
    <section class="map">
        <h2>Nous trouver</h2>
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9916256937595!2d2.292292615509614!3d48.85837007928746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e2964e34e2d%3A0x8ddca9ee380ef7e0!2sTour%20Eiffel!5e0!3m2!1sfr!2sfr!4v1647889123456!5m2!1sfr!2sfr" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>
@endsection