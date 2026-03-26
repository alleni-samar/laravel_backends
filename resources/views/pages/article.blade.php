@extends('layouts.app')

@section('title', $article['titre'] . ' - Blog')
@section('banner')
    @section('banner-title', $article['titre'])
    @section('banner-subtitle', 'Publié par ' . $article['auteur'] . ' le ' . \Carbon\Carbon::parse($article['date'])->format('d/m/Y'))
@endsection

@section('content')
    <div class="article-layout">
        <!-- Article principal -->
        <article class="article-full">
            <div class="article-image">
                <img src="https://via.placeholder.com/800x400" alt="{{ $article['titre'] }}">
            </div>

            <div class="article-meta">
                <span class="article-category">Tutoriel</span>
                <span class="article-read-time"><i class="fas fa-clock"></i> 5 min de lecture</span>
            </div>

            <div class="article-content">
                <p>{{ $article['contenu'] }}</p>
                
                <h2>Introduction</h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.</p>
                
                <h2>Les points clés</h2>
                <ul>
                    <li>Point important numéro 1</li>
                    <li>Point important numéro 2</li>
                    <li>Point important numéro 3</li>
                </ul>
                
                <h2>Conclusion</h2>
                <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident.</p>
            </div>

            <!-- Auteur -->
            <div class="article-author">
                <img src="https://via.placeholder.com/100x100" alt="{{ $article['auteur'] }}">
                <div class="author-info">
                    <h3>À propos de l'auteur</h3>
                    <h4>{{ $article['auteur'] }}</h4>
                    <p>Développeur passionné et rédacteur technique. Expert en Laravel et PHP.</p>
                </div>
            </div>

            <!-- Navigation entre articles -->
            <div class="article-navigation">
                <a href="{{ route('blog') }}" class="nav-back">← Retour au blog</a>
                <div class="nav-articles">
                    <a href="#" class="nav-prev">← Article précédent</a>
                    <a href="#" class="nav-next">Article suivant →</a>
                </div>
            </div>
        </article>

        <!-- Sidebar -->
        <aside class="article-sidebar">
            <!-- Table des matières -->
            <div class="sidebar-widget toc-widget">
                <h3>Dans cet article</h3>
                <ul>
                    <li><a href="#">Introduction</a></li>
                    <li><a href="#">Les points clés</a></li>
                    <li><a href="#">Conclusion</a></li>
                </ul>
            </div>

            <!-- Articles récents -->
            <div class="sidebar-widget recent-articles-widget">
                <h3>Articles récents</h3>
                <ul>
                    @foreach($articles_recents as $id => $art)
                        <li>
                            <a href="{{ route('article', $id) }}">
                                <span class="recent-article-title">{{ $art['titre'] }}</span>
                                <span class="recent-article-date">{{ \Carbon\Carbon::parse($art['date'])->format('d/m/Y') }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Partager -->
            <div class="sidebar-widget share-widget">
                <h3>Partager</h3>
                <div class="share-buttons">
                    <a href="#" class="share-facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="share-twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="share-linkedin"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="share-whatsapp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </aside>
    </div>

    <!-- Articles similaires -->
    <section class="similar-articles">
        <h2>Articles similaires</h2>
        <div class="similar-grid">
            @foreach(array_slice($articles_recents, 0, 3) as $id => $art)
                <div class="similar-card">
                    <img src="https://via.placeholder.com/300x150" alt="{{ $art['titre'] }}">
                    <h3><a href="{{ route('article', $art['id']) }}">{{ $art['titre'] }}</a></h3>
                    <p>{{ $art['extrait'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection