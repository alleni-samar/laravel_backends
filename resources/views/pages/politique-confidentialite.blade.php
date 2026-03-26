@extends('layouts.app')

@section('title', 'Politique de Confidentialité - Mon Site Web')
@section('banner')
    @section('banner-title', 'Politique de Confidentialité')
    @section('banner-subtitle', 'Comment nous protégeons vos données')
@endsection

@section('content')
    <div class="privacy-content">
        <p class="last-update">Dernière mise à jour : {{ $derniere_maj }}</p>

        <section>
            <h2>Introduction</h2>
            <p>Nous accordons une grande importance à la protection de vos données personnelles. Cette politique de confidentialité vous informe sur la manière dont nous collectons, utilisons et protégeons vos informations.</p>
        </section>

        <section>
            <h2>Données collectées</h2>
            <p>Nous pouvons collecter les informations suivantes :</p>
            <ul>
                <li>Nom et prénom</li>
                <li>Adresse email</li>
                <li>Numéro de téléphone</li>
                <li>Adresse IP</li>
                <li>Données de navigation</li>
            </ul>
        </section>

        <section>
            <h2>Utilisation des données</h2>
            <p>Vos données sont utilisées pour :</p>
            <ul>
                <li>Répondre à vos demandes de contact</li>
                <li>Améliorer notre site et nos services</li>
                <li>Vous envoyer notre newsletter (avec votre consentement)</li>
                <li>Respecter nos obligations légales</li>
            </ul>
        </section>

        <section>
            <h2>Partage des données</h2>
            <p>Nous ne vendons pas vos données personnelles. Elles peuvent être partagées uniquement avec nos prestataires techniques dans le cadre de la fourniture de nos services.</p>
        </section>

        <section>
            <h2>Vos droits</h2>
            <p>Conformément au RGPD, vous disposez des droits suivants :</p>
            <ul>
                <li>Droit d'accès à vos données</li>
                <li>Droit de rectification</li>
                <li>Droit à l'effacement</li>
                <li>Droit à la limitation du traitement</li>
                <li>Droit à la portabilité</li>
            </ul>
            <p>Pour exercer vos droits, contactez-nous à privacy@monsite.com</p>
        </section>

        <section>
            <h2>Sécurité</h2>
            <p>Nous mettons en œuvre toutes les mesures techniques et organisationnelles appropriées pour garantir la sécurité de vos données.</p>
        </section>
    </div>
@endsection