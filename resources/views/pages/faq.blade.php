@extends('layouts.app')

@section('title', 'FAQ - Mon Site Web')
@section('banner')
    @section('banner-title', 'Foire Aux Questions')
    @section('banner-subtitle', 'Trouvez les réponses à vos questions')
@endsection

@section('content')
    <section class="faq-search">
        <input type="text" placeholder="Rechercher une question...">
        <button><i class="fas fa-search"></i></button>
    </section>

    <section class="faq-categories">
        <button class="category active">Toutes</button>
        <button class="category">Général</button>
        <button class="category">Services</button>
        <button class="category">Facturation</button>
        <button class="category">Technique</button>
    </section>

    <section class="faq-list">
        @foreach($questions as $faq)
            <div class="faq-item">
                <div class="faq-question">
                    <h3>{{ $faq['question'] }}</h3>
                    <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <p>{{ $faq['reponse'] }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <section class="faq-contact">
        <h2>Vous n'avez pas trouvé votre réponse ?</h2>
        <p>Notre équipe est là pour vous aider</p>
        <a href="{{ route('contact') }}" class="btn btn-primary">Contactez-nous</a>
    </section>

    <script>
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                faqItem.classList.toggle('active');
                
                const icon = question.querySelector('.faq-toggle i');
                if (faqItem.classList.contains('active')) {
                    icon.classList.remove('fa-plus');
                    icon.classList.add('fa-minus');
                } else {
                    icon.classList.remove('fa-minus');
                    icon.classList.add('fa-plus');
                }
            });
        });
    </script>
@endsection