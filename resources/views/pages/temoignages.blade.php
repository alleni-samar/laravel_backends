@extends('layouts.app')

@section('title', 'Témoignages - Mon Site Web')
@section('banner')
    @section('banner-title', 'Témoignages Clients')
    @section('banner-subtitle', 'Ce que nos clients disent de nous')
@endsection

@section('content')
    <div class="testimonials-grid">
        @foreach($temoignages as $temoignage)
            <div class="testimonial-card">
                <div class="testimonial-rating">
                    @for($i = 0; $i < $temoignage['note']; $i++)
                        <i class="fas fa-star"></i>
                    @endfor
                </div>
                <p class="testimonial-text">"{{ $temoignage['commentaire'] }}"</p>
                <div class="testimonial-author">
                    <img src="https://via.placeholder.com/60x60" alt="{{ $temoignage['nom'] }}">
                    <div class="author-details">
                        <h4>{{ $temoignage['nom'] }}</h4>
                        <p>{{ $temoignage['entreprise'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection