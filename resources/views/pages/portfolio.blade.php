@extends('layouts.app')

@section('title', 'Portfolio - Mon Site Web')
@section('banner')
    @section('banner-title', 'Notre Portfolio')
    @section('banner-subtitle', 'Découvrez nos réalisations')
@endsection

@section('content')
    <section class="portfolio-filter">
        <button class="filter-btn active" data-filter="all">Tous</button>
        <button class="filter-btn" data-filter="web">Web</button>
        <button class="filter-btn" data-filter="mobile">Mobile</button>
        <button class="filter-btn" data-filter="design">Design</button>
    </section>

    <section class="portfolio-grid">
        @foreach($projets as $projet)
            <div class="portfolio-item" data-category="web">
                <div class="portfolio-image">
                    <img src="https://via.placeholder.com/400x300" alt="{{ $projet['nom'] }}">
                    <div class="portfolio-overlay">
                        <h3>{{ $projet['nom'] }}</h3>
                        <p>{{ $projet['description'] }}</p>
                        <div class="portfolio-tech">
                            @foreach($projet['technos'] as $techno)
                                <span class="tech-tag">{{ $techno }}</span>
                            @endforeach
                        </div>
                        <button class="btn-view">Voir le projet</button>
                    </div>
                </div>
                <div class="portfolio-info">
                    <h3>{{ $projet['nom'] }}</h3>
                    <p>Client : {{ $projet['client'] }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <script>
        // Filtrage simple du portfolio
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const filter = btn.dataset.filter;
                document.querySelectorAll('.portfolio-item').forEach(item => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endsection