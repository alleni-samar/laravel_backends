@extends('layouts.app')

@section('title', 'Mentions Légales - Mon Site Web')
@section('banner')
    @section('banner-title', 'Mentions Légales')
    @section('banner-subtitle', 'Informations légales concernant notre site')
@endsection

@section('content')
    <div class="legal-content">
        <section>
            <h2>Éditeur du site</h2>
            <p><strong>{{ $editeur }}</strong></p>
            <ul>
                <li>Capital social : {{ $capital }}</li>
                <li>RCS : {{ $rcs }}</li>
                <li>SIRET : {{ $siret }}</li>
                <li>Numéro TVA : {{ $tva }}</li>
                <li>Directeur de la publication : {{ $directeur }}</li>
            </ul>
        </section>

        <section>
            <h2>Hébergement</h2>
            <p>Ce site est hébergé par :</p>
            <ul>
                <li>Société : OVH SAS</li>
                <li>Adresse : 2 rue Kellermann, 59100 Roubaix</li>
                <li>Téléphone : 1007</li>
            </ul>
        </section>

        <section>
            <h2>Propriété intellectuelle</h2>
            <p>L'ensemble du contenu de ce site (textes, images, vidéos, etc.) est protégé par le droit d'auteur. Toute reproduction est interdite sans autorisation préalable.</p>
        </section>

        <section>
            <h2>Cookies</h2>
            <p>Ce site utilise des cookies pour améliorer l'expérience utilisateur. En continuant à naviguer, vous acceptez leur utilisation.</p>
        </section>

        <section>
            <h2>Contact</h2>
            <p>Pour toute question concernant ces mentions légales :</p>
            <ul>
                <li>Email : contact@monsite.com</li>
                <li>Téléphone : +33 1 23 45 67 89</li>
            </ul>
        </section>
    </div>
@endsection