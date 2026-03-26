@extends('layouts.app')

@section('title', 'Accueil - Mon Site Web')

@section('styles')
<style>
    /* ===== VARIABLES ===== */
    :root {
        --primary: #4361ee;
        --primary-dark: #3a56d4;
        --secondary: #7209b7;
        --accent: #f72585;
        --dark: #1e1b4b;
        --light: #f8fafc;
        --gray: #64748b;
        --success: #10b981;
        --white: #ffffff;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ===== RESET & BASE ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        line-height: 1.6;
        color: var(--dark);
        background: var(--white);
    }

    section {
        position: relative;
        overflow: hidden;
    }

    /* ===== HERO SECTION ===== */
    .hero {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
        color: var(--white);
        padding: 8rem 2rem;
        text-align: center;
        position: relative;
        isolation: isolate;
    }

    .hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.2;
        z-index: -1;
    }

    .hero h1 {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 1.5rem;
        animation: fadeInDown 1s ease;
        text-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .hero-description {
        font-size: clamp(1rem, 2vw, 1.25rem);
        max-width: 700px;
        margin: 0 auto 2.5rem;
        opacity: 0.95;
        animation: fadeInUp 1s ease 0.2s both;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        animation: fadeInUp 1s ease 0.4s both;
    }

    .btn {
        display: inline-block;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        border: 2px solid transparent;
        font-size: 1rem;
        cursor: pointer;
        box-shadow: var(--shadow-md);
    }

    .btn-primary {
        background: var(--white);
        color: var(--primary);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-xl);
        background: var(--light);
    }

    .btn-secondary {
        background: transparent;
        color: var(--white);
        border-color: var(--white);
        backdrop-filter: blur(5px);
    }

    .btn-secondary:hover {
        background: var(--white);
        color: var(--primary);
        transform: translateY(-3px);
    }

    /* ===== STATS SECTION ===== */
    .stats {
        padding: 5rem 2rem;
        background: var(--white);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .stat-item {
        text-align: center;
        padding: 2.5rem 1.5rem;
        background: var(--light);
        border-radius: 20px;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .stat-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        transform: scaleX(0);
        transition: var(--transition);
    }

    .stat-item:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .stat-item:hover::before {
        transform: scaleX(1);
    }

    .stat-number {
        display: block;
        font-size: 3.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        line-height: 1;
    }

    .stat-label {
        font-size: 1rem;
        color: var(--gray);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
    }

    /* ===== FEATURED SERVICES ===== */
    .featured-services {
        padding: 5rem 2rem;
        background: linear-gradient(135deg, var(--light) 0%, var(--white) 100%);
    }

    .featured-services h2 {
        text-align: center;
        font-size: clamp(2rem, 4vw, 2.5rem);
        font-weight: 700;
        margin-bottom: 3rem;
        position: relative;
    }

    .featured-services h2 span {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .featured-services h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        border-radius: 2px;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .service-card {
        background: var(--white);
        padding: 2.5rem 1.5rem;
        border-radius: 20px;
        text-align: center;
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }

    .service-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        transform: translateY(100%);
        transition: var(--transition);
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-xl);
    }

    .service-card:hover::after {
        transform: translateY(0);
    }

    .service-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        transition: var(--transition);
    }

    .service-card:hover .service-icon {
        transform: rotateY(180deg);
    }

    .service-icon i {
        font-size: 2rem;
        color: var(--white);
    }

    .service-card h3 {
        font-size: 1.25rem;
        margin-bottom: 1rem;
        color: var(--dark);
        font-weight: 700;
    }

    .service-card p {
        color: var(--gray);
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .btn-link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-link:hover {
        color: var(--accent);
        gap: 1rem;
    }

    /* ===== ABOUT PREVIEW ===== */
    .about-preview {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 4rem;
        padding: 5rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
        align-items: center;
    }

    .about-content h2 {
        font-size: clamp(2rem, 4vw, 2.5rem);
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: var(--dark);
    }

    .about-content h2 span {
        color: var(--primary);
    }

    .about-content p {
        color: var(--gray);
        line-height: 1.8;
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }

    .features-list {
        list-style: none;
        padding: 0;
        margin-bottom: 2.5rem;
        display: grid;
        gap: 1rem;
    }

    .features-list li {
        display: flex;
        align-items: center;
        gap: 1rem;
        font-size: 1rem;
        color: var(--dark);
    }

    .features-list i {
        width: 24px;
        height: 24px;
        background: linear-gradient(135deg, var(--success), #34d399);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 0.75rem;
    }

    .about-image {
        position: relative;
    }

    .about-image::before {
        content: '';
        position: absolute;
        top: -20px;
        right: -20px;
        width: 100%;
        height: 100%;
        border: 4px solid var(--primary);
        border-radius: 20px;
        z-index: -1;
    }

    .about-image img {
        width: 100%;
        border-radius: 20px;
        box-shadow: var(--shadow-xl);
        transition: var(--transition);
    }

    .about-image:hover img {
        transform: scale(1.02);
    }

    /* ===== LATEST POSTS ===== */
    .latest-posts {
        padding: 5rem 2rem;
        background: linear-gradient(135deg, var(--light) 0%, var(--white) 100%);
    }

    .latest-posts h2 {
        text-align: center;
        font-size: clamp(2rem, 4vw, 2.5rem);
        font-weight: 700;
        margin-bottom: 3rem;
        position: relative;
    }

    .latest-posts h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        border-radius: 2px;
    }

    .posts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .post-card {
        background: var(--white);
        padding: 2rem;
        border-radius: 20px;
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }

    .post-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 0;
        background: linear-gradient(180deg, var(--primary), var(--accent));
        transition: var(--transition);
    }

    .post-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .post-card:hover::before {
        height: 100%;
    }

    .post-card h3 {
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }

    .post-card h3 a {
        color: var(--dark);
        text-decoration: none;
        transition: var(--transition);
    }

    .post-card h3 a:hover {
        color: var(--primary);
    }

    .post-meta {
        color: var(--gray);
        font-size: 0.875rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .post-excerpt {
        color: var(--gray);
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .read-more {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .read-more:hover {
        color: var(--accent);
        gap: 1rem;
    }

    /* ===== NEWSLETTER ===== */
    .newsletter {
        padding: 5rem 2rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: var(--white);
        text-align: center;
        position: relative;
        isolation: isolate;
    }

    .newsletter::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
        z-index: -1;
    }

    .newsletter-content {
        max-width: 600px;
        margin: 0 auto;
    }

    .newsletter-content h2 {
        font-size: clamp(2rem, 4vw, 2.5rem);
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .newsletter-content p {
        font-size: 1.125rem;
        margin-bottom: 2.5rem;
        opacity: 0.95;
    }

    .newsletter-form {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .newsletter-form input {
        flex: 1;
        min-width: 250px;
        padding: 1rem 1.5rem;
        border: none;
        border-radius: 50px;
        font-size: 1rem;
        outline: none;
        transition: var(--transition);
    }

    .newsletter-form input:focus {
        box-shadow: 0 0 0 4px rgba(255,255,255,0.3);
    }

    .newsletter-form .btn-primary {
        background: var(--dark);
        color: var(--white);
        border: none;
    }

    .newsletter-form .btn-primary:hover {
        background: var(--accent);
        transform: translateY(-3px);
    }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 1024px) {
        .about-preview {
            gap: 2rem;
        }
    }

    @media (max-width: 768px) {
        .hero {
            padding: 6rem 1.5rem;
        }

        .about-preview {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .about-content {
            order: 2;
        }

        .about-image {
            order: 1;
            max-width: 500px;
            margin: 0 auto;
        }

        .about-image::before {
            display: none;
        }

        .features-list {
            text-align: left;
            max-width: 400px;
            margin: 0 auto 2.5rem;
        }

        .posts-grid {
            grid-template-columns: 1fr;
            max-width: 500px;
        }

        .newsletter-form {
            flex-direction: column;
            align-items: center;
        }

        .newsletter-form input {
            width: 100%;
            max-width: 400px;
        }
    }

    @media (max-width: 480px) {
        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }

        .btn {
            width: 100%;
            max-width: 280px;
            text-align: center;
        }

        .stat-item {
            padding: 1.5rem;
        }

        .service-card {
            padding: 1.5rem;
        }

        .post-card {
            padding: 1.5rem;
        }
    }

    /* ===== UTILITY CLASSES ===== */
    .text-gradient {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }
</style>
@endsection

@section('banner')
    @section('banner-title', 'Bienvenue sur MonSite')
    @section('banner-subtitle', 'Votre partenaire pour des solutions web innovantes')
@endsection

@section('content')
    <!-- Section Hero -->
    <section class="hero">
        <h1>{{ $titre }}</h1>
        <p class="hero-description">{{ $description }}</p>
        <div class="hero-buttons">
            <a href="{{ route('services') }}" class="btn btn-primary">Nos services</a>
            <a href="{{ route('contact') }}" class="btn btn-secondary">Nous contacter</a>
        </div>
    </section>

    <!-- Section Chiffres clés -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-number">{{ $chiffres['projets'] }}+</span>
                <span class="stat-label">Projets réalisés</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $chiffres['clients'] }}+</span>
                <span class="stat-label">Clients satisfaits</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $chiffres['annees'] }}</span>
                <span class="stat-label">Années d'expérience</span>
            </div>
        </div>
    </section>

    <!-- Section Services -->
    <section class="featured-services">
        <h2><span>Nos</span> services phares</h2>
        <div class="services-grid">
            @foreach($services_accueil as $service)
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>{{ $service }}</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p>
                    <a href="{{ route('services') }}" class="btn-link">En savoir plus →</a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Section À propos rapide -->
    <section class="about-preview">
        <div class="about-content">
            <h2>Pourquoi <span>nous choisir ?</span></h2>
            <p>Nous combinons expertise technique et créativité pour offrir des solutions web qui répondent parfaitement à vos besoins. Notre approche centrée sur le client garantit des résultats à la hauteur de vos attentes.</p>
            <ul class="features-list">
                <li><i class="fas fa-check"></i> Équipe d'experts passionnés</li>
                <li><i class="fas fa-check"></i> Méthodologie agile</li>
                <li><i class="fas fa-check"></i> Support et maintenance inclus</li>
                <li><i class="fas fa-check"></i> Prix compétitifs</li>
            </ul>
            <a href="{{ route('a-propos') }}" class="btn btn-primary">En savoir plus sur nous</a>
        </div>
        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="À propos de nous">
        </div>
    </section>

    <!-- Section Derniers articles -->
    <section class="latest-posts">
        <h2>Derniers articles</h2>
        <div class="posts-grid">
            @foreach($articles ?? [] as $article)
                <article class="post-card">
                    <h3><a href="{{ route('article', $article['id']) }}">{{ $article['titre'] }}</a></h3>
                    <p class="post-meta">
                        <i class="far fa-user"></i> {{ $article['auteur'] }} 
                        <i class="far fa-calendar"></i> {{ $article['date'] }}
                    </p>
                    <p class="post-excerpt">{{ $article['extrait'] }}</p>
                    <a href="{{ route('article', $article['id']) }}" class="read-more">Lire l'article →</a>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Section Newsletter -->
    <section class="newsletter">
        <div class="newsletter-content">
            <h2>Restez informé</h2>
            <p>Inscrivez-vous à notre newsletter pour recevoir nos actualités et conseils exclusifs</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Votre adresse email" required>
                <button type="submit" class="btn btn-primary">S'inscrire</button>
            </form>
        </div>
    </section>
@endsection