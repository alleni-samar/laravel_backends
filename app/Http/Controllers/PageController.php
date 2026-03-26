<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Données simulées pour les articles du blog
    private function getArticles()
    {
        return [
            1 => [
                'id' => 1,
                'titre' => 'Introduction à Laravel 10',
                'auteur' => 'Jean Dupont',
                'date' => '2024-01-15',
                'extrait' => 'Découvrez les nouvelles fonctionnalités de Laravel 10 et comment bien démarrer avec ce framework PHP moderne...',
                'contenu' => 'Laravel 10 est la dernière version majeure du framework PHP le plus populaire. Elle apporte de nombreuses améliorations comme un système de validation plus robuste, des performances accrues et une meilleure intégration avec les outils modernes. Dans cet article, nous allons explorer les bases du framework et créer notre première application.'
            ],
            2 => [
                'id' => 2,
                'titre' => 'Les bases du HTML/CSS pour les débutants',
                'auteur' => 'Marie Martin',
                'date' => '2024-01-10',
                'extrait' => 'Apprenez à structurer vos pages web avec HTML et à les styliser avec CSS. Un guide pas à pas pour les débutants...',
                'contenu' => 'HTML (HyperText Markup Language) est le langage de base pour créer des pages web. Il permet de structurer le contenu avec des balises. CSS (Cascading Style Sheets) quant à lui, permet de styliser cette structure. Ensemble, ils forment la base de tout site web. Dans ce tutoriel, nous allons créer une page simple et la styliser.'
            ],
            3 => [
                'id' => 3,
                'titre' => 'JavaScript pour les débutants',
                'auteur' => 'Pierre Durant',
                'date' => '2024-01-05',
                'extrait' => 'Les concepts fondamentaux de JavaScript expliqués simplement. Parfait pour commencer avec la programmation web...',
                'contenu' => 'JavaScript est le langage de programmation qui rend les sites web interactifs. Avec lui, vous pouvez créer des animations, valider des formulaires, charger du contenu dynamiquement et bien plus. Dans cet article, nous couvrons les bases : variables, fonctions, boucles et événements.'
            ],
            4 => [
                'id' => 4,
                'titre' => 'Guide complet du Responsive Design',
                'auteur' => 'Sophie Bernard',
                'date' => '2023-12-28',
                'extrait' => 'Créez des sites web qui s\'adaptent parfaitement à tous les écrans : mobiles, tablettes et desktop...',
                'contenu' => 'Le responsive design est essentiel dans le développement web moderne. Avec la multitude d\'appareils utilisés pour naviguer, vos sites doivent s\'adapter à toutes les tailles d\'écran. Nous allons voir comment utiliser les media queries, les unités flexibles et les grilles CSS pour créer des designs responsives.'
            ],
            5 => [
                'id' => 5,
                'titre' => '10 conseils pour optimiser votre SEO',
                'auteur' => 'Luc Moreau',
                'date' => '2023-12-20',
                'extrait' => 'Améliorez le référencement de votre site et gagnez en visibilité sur les moteurs de recherche...',
                'contenu' => 'Le SEO (Search Engine Optimization) est crucial pour la visibilité de votre site. Dans cet article, je partage 10 conseils pratiques pour améliorer votre référencement : optimisation des balises, vitesse de chargement, contenu de qualité, backlinks, et bien plus. Appliquez ces conseils et vous verrez votre trafic augmenter !'
            ]
        ];
    }

    // Pages principales
    public function accueil()
    {
        $data = [
            'titre' => 'Bienvenue sur notre site',
            'description' => 'Nous sommes une entreprise passionnée par la création de solutions web innovantes.',
            'services_accueil' => ['Développement Web', 'Design Graphique', 'Consulting IT'],
            'chiffres' => [
                'projets' => 150,
                'clients' => 80,
                'annees' => 5
            ]
        ];
        return view('pages.accueil', $data);
    }

    public function aPropos()
    {
        $data = [
            'titre' => 'À propos de nous',
            'histoire' => 'Fondée en 2019, notre entreprise est née de la passion de trois amis pour le développement web. Depuis, nous avons grandi et accompagné plus de 80 clients dans leur transformation digitale.',
            'mission' => 'Notre mission est de fournir des solutions web de qualité, accessibles et innovantes à toutes les entreprises, quelle que soit leur taille.',
            'vision' => 'Devenir le partenaire de référence pour les entreprises en quête de transformation digitale en Europe.',
            'valeurs' => ['Innovation', 'Qualité', 'Transparence', 'Engagement'],
            'equipe' => [
                ['nom' => 'Jean Dupont', 'poste' => 'Fondateur & CEO', 'bio' => 'Expert en développement avec 10 ans d\'expérience'],
                ['nom' => 'Marie Martin', 'poste' => 'Directrice Technique', 'bio' => 'Passionnée par les nouvelles technologies'],
                ['nom' => 'Pierre Durant', 'poste' => 'Lead Developer', 'bio' => 'Spécialiste Laravel et architectures complexes'],
                ['nom' => 'Sophie Bernard', 'poste' => 'UX/UI Designer', 'bio' => 'Créative et attentive aux détails'],
                ['nom' => 'Luc Moreau', 'poste' => 'Chef de projet', 'bio' => 'Organisé et à l\'écoute des clients']
            ]
        ];
        return view('pages.a-propos', $data);
    }

    public function services()
    {
        $data = [
            'titre' => 'Nos Services',
            'services' => [
                [
                    'nom' => 'Développement Web',
                    'description' => 'Création de sites vitrines, e-commerce et applications web sur mesure.',
                    'prix' => 'Sur devis',
                    'duree' => '2-8 semaines'
                ],
                [
                    'nom' => 'Design Graphique',
                    'description' => 'Création d\'identités visuelles, logos, chartes graphiques et maquettes UI/UX.',
                    'prix' => 'À partir de 500€',
                    'duree' => '1-3 semaines'
                ],
                [
                    'nom' => 'Consulting IT',
                    'description' => 'Conseil en architecture technique, optimisation de code et audit de sécurité.',
                    'prix' => '500€/jour',
                    'duree' => 'Flexible'
                ],
                [
                    'nom' => 'Marketing Digital',
                    'description' => 'Stratégie SEO, campagnes publicitaires et gestion des réseaux sociaux.',
                    'prix' => 'Sur devis',
                    'duree' => 'Mensuel'
                ],
                [
                    'nom' => 'Maintenance Technique',
                    'description' => 'Mise à jour, sauvegarde et support technique pour vos applications.',
                    'prix' => 'À partir de 200€/mois',
                    'duree' => 'Continu'
                ]
            ]
        ];
        return view('pages.services', $data);
    }

    public function blog()
    {
        $data = [
            'titre' => 'Notre Blog',
            'articles' => $this->getArticles()
        ];
        return view('pages.blog', $data);
    }

    public function article($id)
    {
        $articles = $this->getArticles();
        
        if (!isset($articles[$id])) {
            abort(404);
        }
        
        $article = $articles[$id];
        $articles_recents = array_slice($articles, 0, 3, true);
        
        $data = [
            'article' => $article,
            'articles_recents' => $articles_recents
        ];
        
        return view('pages.article', $data);
    }

    public function contact()
    {
        $data = [
            'titre' => 'Contactez-nous',
            'email' => 'contact@monsite.com',
            'telephone' => '+33 1 23 45 67 89',
            'adresse' => '123 Avenue de la République, 75011 Paris',
            'horaires' => 'Lun-Ven: 9h-18h',
            'reseaux' => [
                'facebook' => 'https://facebook.com/monsite',
                'twitter' => 'https://twitter.com/monsite',
                'linkedin' => 'https://linkedin.com/company/monsite',
                'github' => 'https://github.com/monsite'
            ]
        ];
        return view('pages.contact', $data);
    }

    // Pages supplémentaires
    public function faq()
    {
        $data = [
            'titre' => 'Foire Aux Questions',
            'questions' => [
                [
                    'question' => 'Quels sont vos délais de livraison ?',
                    'reponse' => 'Les délais varient selon la complexité du projet, généralement entre 2 et 8 semaines.'
                ],
                [
                    'question' => 'Proposez-vous un service après-vente ?',
                    'reponse' => 'Oui, nous offrons 3 mois de support gratuit après la livraison.'
                ],
                [
                    'question' => 'Quels modes de paiement acceptez-vous ?',
                    'reponse' => 'Nous acceptons les virements bancaires, cartes de crédit et PayPal.'
                ]
            ]
        ];
        return view('pages.faq', $data);
    }

    public function mentionsLegales()
    {
        $data = [
            'titre' => 'Mentions Légales',
            'editeur' => 'Notre Société SAS',
            'capital' => '50 000 €',
            'rcs' => 'Paris B 123 456 789',
            'siret' => '123 456 789 00012',
            'tva' => 'FR 12 345678901',
            'directeur' => 'Jean Dupont'
        ];
        return view('pages.mentions-legales', $data);
    }

    public function politiqueConfidentialite()
    {
        $data = [
            'titre' => 'Politique de Confidentialité',
            'derniere_maj' => '01/01/2024'
        ];
        return view('pages.politique-confidentialite', $data);
    }

    public function portfolio()
    {
        $data = [
            'titre' => 'Notre Portfolio',
            'projets' => [
                [
                    'nom' => 'E-commerce Mode',
                    'client' => 'Fashion Store',
                    'technos' => ['Laravel', 'Vue.js', 'MySQL'],
                    'image' => 'projet1.jpg',
                    'description' => 'Site e-commerce pour une boutique de vêtements'
                ],
                [
                    'nom' => 'Application de Gestion',
                    'client' => 'LogiCorp',
                    'technos' => ['Laravel', 'React', 'PostgreSQL'],
                    'image' => 'projet2.jpg',
                    'description' => 'Application de gestion de stocks et commandes'
                ],
                [
                    'nom' => 'Site Vitrine',
                    'client' => 'Restaurant Le Gourmet',
                    'technos' => ['Laravel', 'Bootstrap', 'MySQL'],
                    'image' => 'projet3.jpg',
                    'description' => 'Site vitrine avec réservation en ligne'
                ]
            ]
        ];
        return view('pages.portfolio', $data);
    }

    public function temoignages()
    {
        $data = [
            'titre' => 'Témoignages Clients',
            'temoignages' => [
                [
                    'nom' => 'Sophie Martin',
                    'entreprise' => 'TechStart',
                    'commentaire' => 'Excellent travail ! L\'équipe a su comprendre nos besoins et livrer un produit de qualité dans les délais.',
                    'note' => 5
                ],
                [
                    'nom' => 'Thomas Dubois',
                    'entreprise' => 'Digital Agency',
                    'commentaire' => 'Professionnels et à l\'écoute. Je recommande vivement leurs services.',
                    'note' => 5
                ],
                [
                    'nom' => 'Julie Lambert',
                    'entreprise' => 'E-shop Plus',
                    'commentaire' => 'Un accompagnement parfait de A à Z. Le résultat dépasse nos attentes.',
                    'note' => 5
                ]
            ]
        ];
        return view('pages.temoignages', $data);
    }

    public function equipe()
    {
        $data = [
            'titre' => 'Notre Équipe',
            'membres' => [
                [
                    'nom' => 'Jean Dupont',
                    'poste' => 'Fondateur & CEO',
                    'bio' => '10 ans d\'expérience dans le développement web et la gestion d\'entreprise.',
                    'email' => 'jean@monsite.com'
                ],
                [
                    'nom' => 'Marie Martin',
                    'poste' => 'Directrice Technique',
                    'bio' => 'Experte en architecture logicielle et en gestion d\'équipes techniques.',
                    'email' => 'marie@monsite.com'
                ],
                [
                    'nom' => 'Pierre Durant',
                    'poste' => 'Lead Developer',
                    'bio' => 'Spécialiste Laravel et frameworks PHP modernes.',
                    'email' => 'pierre@monsite.com'
                ],
                [
                    'nom' => 'Sophie Bernard',
                    'poste' => 'UX/UI Designer',
                    'bio' => 'Passionnée par le design centré utilisateur et l\'accessibilité.',
                    'email' => 'sophie@monsite.com'
                ]
            ]
        ];
        return view('pages.equipe', $data);
    }

    public function carrieres()
    {
        $data = [
            'titre' => 'Carrières',
            'offres' => [
                [
                    'titre' => 'Développeur Laravel Junior',
                    'type' => 'CDI',
                    'lieu' => 'Paris',
                    'description' => 'Nous recherchons un développeur passionné pour rejoindre notre équipe.'
                ],
                [
                    'titre' => 'Chef de projet digital',
                    'type' => 'CDI',
                    'lieu' => 'Paris',
                    'description' => 'Gestion de projets web pour nos clients.'
                ]
            ]
        ];
        return view('pages.carrieres', $data);
    }

    public function presse()
    {
        $data = [
            'titre' => 'Espace Presse',
            'communiques' => [
                [
                    'titre' => 'Notre entreprise lève 1M€',
                    'date' => '2023-12-15',
                    'description' => 'Pour accélérer notre développement et recruter.'
                ],
                [
                    'titre' => 'Prix de l\'innovation 2023',
                    'date' => '2023-11-20',
                    'description' => 'Récompensés pour notre plateforme innovante.'
                ]
            ]
        ];
        return view('pages.presse', $data);
    }
}