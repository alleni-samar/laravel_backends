@extends('layouts.app')

@section('title', 'Blog - Mon Site Web')
@section('banner')
    @section('banner-title', 'Notre Blog')
    @section('banner-subtitle', 'Actualités, tutoriels et conseils')
@endsection

@section('content')
    <section class="blog-header">
        <p>Découvrez nos derniers articles sur le développement web, le design et les tendances digitales.</p>
    </section>

    <div class="blog-layout">
        <!-- Articles principaux -->
        <section class="blog-main">
            @foreach($articles as $id => $article)
                <article class="blog-card">
                    <div class="blog-card-image">
                        <img src="https://via.placeholder.com/300x200" alt="{{ $article['titre'] }}">
                    </div>
                    <div class="blog-card-content">
                        <div class="blog-meta">
                            <span class="blog-author"><i class="fas fa-user"></i> {{ $article['auteur'] }}</span>
                            <span class="blog-date"><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($article['date'])->format('d/m/Y') }}</span>
                        </div>
                        <h2><a href="{{ route('article', $id) }}">{{ $article['titre'] }}</a></h2>
                        <p class="blog-excerpt">{{ $article['extrait'] }}</p>
                        <div class="blog-footer">
                            <a href="{{ route('article', $id) }}" class="read-more">Lire la suite →</a>
                            <span class="blog-read-time"><i class="fas fa-clock"></i> 5 min de lecture</span>
                        </div>
                    </div>
                </article>
            @endforeach

            <!-- Pagination -->
            <div class="pagination">
                <a href="#" class="pagination-prev disabled">← Précédent</a>
                <span class="pagination-current">Page 1 sur 3</span>
                <a href="#" class="pagination-next">Suivant →</a>
            </div>
        </section>

        <!-- Sidebar -->
        <aside class="blog-sidebar">
            <!-- Recherche -->
            <div class="sidebar-widget search-widget">
                <h3>Rechercher</h3>
                <form>
                    <input type="text" placeholder="Rechercher un article...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <!-- Catégories -->
            <div class="sidebar-widget categories-widget">
                <h3>Catégories</h3>
                <ul>
                    <li><a href="#">Laravel (12)</a></li>
                    <li><a href="#">PHP (8)</a></li>
                    <li><a href="#">JavaScript (6)</a></li>
                    <li><a href="#">CSS (5)</a></li>
                    <li><a href="#">Tutoriels (10)</a></li>
                </ul>
            </div>

            <!-- Articles récents -->
            <div class="sidebar-widget recent-posts-widget">
                <h3>Articles récents</h3>
                <ul>
                    @foreach(array_slice($articles, 0, 3, true) as $id => $article)
                        <li>
                            <a href="{{ route('article', $id) }}">
                                <span class="recent-post-title">{{ $article['titre'] }}</span>
                                <span class="recent-post-date">{{ \Carbon\Carbon::parse($article['date'])->format('d/m/Y') }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Tags -->
            <div class="sidebar-widget tags-widget">
                <h3>Tags populaires</h3>
                <div class="tags-cloud">
                    <a href="#">Laravel</a>
                    <a href="#">PHP</a>
                    <a href="#">JavaScript</a>
                    <a href="#">CSS</a>
                    <a href="#">HTML</a>
                    <a href="#">Vue.js</a>
                    <a href="#">MySQL</a>
                </div>
            </div>
        </aside>
    </div>
@endsection