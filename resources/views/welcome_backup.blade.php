<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NutriShop - Compléments Alimentaires</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4F46E5;
            --primary-hover: #4338CA;
            --secondary: #10B981;
            --dark-bg: #0F172A;
            --dark-surface: #1E293B;
            --dark-surface-border: #334155;
            --text-main: #F8FAFC;
            --text-muted: #94A3B8;
            --accent: #F43F5E;
            --radius-md: 12px;
            --radius-lg: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Navbar */
        nav {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--dark-surface-border);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-main);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo span {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--text-main);
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--dark-surface-border);
            color: var(--text-main);
        }

        .btn-outline:hover {
            background: var(--dark-surface);
            border-color: var(--text-muted);
            box-shadow: none;
        }

        /* Hero Section */
        .hero {
            padding: 6rem 5%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
        }

        /* Decorative blobs */
        .hero::before {
            content: '';
            position: absolute;
            top: -10%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(79,70,229,0.15) 0%, rgba(0,0,0,0) 70%);
            z-index: -1;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -10%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(16,185,129,0.1) 0%, rgba(0,0,0,0) 70%);
            z-index: -1;
        }

        .hero-content h1 {
            font-size: 4rem;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            background: linear-gradient(to right, #fff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-content p {
            font-size: 1.2rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .hero-image-wrapper {
            position: relative;
        }

        .hero-image {
            width: 100%;
            border-radius: var(--radius-lg);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: float 6s ease-in-out infinite;
        }

        .glass-card {
            position: absolute;
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            gap: 1rem;
            bottom: -20px;
            left: -20px;
            animation: float 6s ease-in-out infinite reverse;
        }

        .glass-card i {
            font-size: 2rem;
            color: var(--secondary);
        }

        /* Categories */
        .categories {
            padding: 4rem 5%;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .section-header p {
            color: var(--text-muted);
        }

        .cat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .cat-card {
            background: var(--dark-surface);
            border: 1px solid var(--dark-surface-border);
            border-radius: var(--radius-md);
            padding: 2rem;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .cat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .cat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: inline-block;
            transition: var(--transition);
        }

        .cat-card:hover .cat-icon {
            transform: scale(1.1);
        }

        /* Products */
        .products {
            padding: 4rem 5%;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: var(--dark-surface);
            border: 1px solid var(--dark-surface-border);
            border-radius: var(--radius-md);
            overflow: hidden;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-8px);
            border-color: var(--text-muted);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .product-img-wrap {
            position: relative;
            height: 220px;
            overflow: hidden;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .product-card:hover .product-img {
            transform: scale(1.05);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(4px);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .product-info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-title {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .product-benefits {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 1rem;
            flex-grow: 1;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary);
        }

        .btn-add {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            border: 1px solid var(--primary);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-add:hover {
            background: var(--primary);
            color: white;
            transform: scale(1.1);
        }

        /* Value Adds Section */
        .features {
            padding: 5rem 5%;
            background: linear-gradient(180deg, var(--dark-bg) 0%, rgba(30,41,59,0.5) 100%);
            border-top: 1px solid var(--dark-surface-border);
            margin-top: 2rem;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: rgba(79,70,229,0.1);
            color: var(--primary);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        /* Responsive */
        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
                padding-top: 3rem;
            }
            .hero-content h1 {
                font-size: 3rem;
            }
            .glass-card {
                left: 10px;
                bottom: 10px;
            }
            .nav-links {
                display: none; /* simple mobile hide for demo */
            }
        }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="logo">
            <i class="fa-solid fa-leaf"></i> Nutri<span>Shop</span>
        </a>
        <div class="nav-links">
            <a href="#">Produits</a>
            <a href="#">Catégories</a>
            <a href="#">Aide au Choix <i class="fa-solid fa-sparkles" style="color:var(--primary); font-size:0.8em; margin-left:2px;"></i></a>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="#" class="btn btn-outline"><i class="fa-solid fa-magnifying-glass"></i></a>
            <a href="#" class="btn btn-outline"><i class="fa-solid fa-cart-shopping"></i></a>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn">Connexion</a>
                @endauth
            @else
                <a href="#" class="btn"><i class="fa-solid fa-user"></i> Compte</a>
            @endif
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Atteignez vos objectifs avec <span style="color: var(--primary);">NutriShop</span></h1>
            <p>Des compléments alimentaires certifiés et de haute qualité, sélectionnés pour optimiser vos performances, votre énergie et votre bien-être. Découvrez notre aide intelligente pour trouver le produit parfait pour <strong>votre profil</strong>.</p>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="#produits" class="btn">Découvrir les produits <i class="fa-solid fa-arrow-right"></i></a>
                <a href="#" class="btn btn-outline"><i class="fa-solid fa-brain"></i> Assistant de Choix</a>
            </div>
        </div>
        <div class="hero-image-wrapper">
            <img src="https://images.unsplash.com/photo-1579722820308-d74e571900a9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" alt="Nutrition Sportive" class="hero-image">
            <div class="glass-card">
                <i class="fa-solid fa-check-circle"></i>
                <div>
                    <h4 style="margin-bottom: 4px;">Produits 100% Certifiés</h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin:0;">Normes de qualité strictes</p>
                </div>
            </div>
        </div>
    </section>

    <section class="categories">
        <div class="section-header">
            <h2>Catégories Populaires</h2>
            <p>Trouvez rapidement ce dont vous avez besoin</p>
        </div>
        <div class="cat-grid">
            @foreach($categories as $category)
                <div class="cat-card">
                    <span class="cat-icon">{{ $category['icon'] }}</span>
                    <h3>{{ $category['name'] }}</h3>
                </div>
            @endforeach
        </div>
    </section>

    <section class="products" id="produits">
        <div class="section-header">
            <h2>Nos Meilleurs Ventes</h2>
            <p>Les compléments les plus appréciés par nos clients</p>
        </div>
        <div class="product-grid">
            @foreach($products as $product)
                <div class="product-card">
                    <div class="product-img-wrap">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="product-img">
                        <div class="product-badge">{{ $product['category'] }}</div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title">{{ $product['name'] }}</h3>
                        <p class="product-benefits"><i class="fa-solid fa-check" style="color:var(--secondary); margin-right:5px;"></i> {{ $product['benefits'] }}</p>
                        
                        <div class="product-footer">
                            <span class="product-price">{{ number_format($product['price'], 2) }} €</span>
                            <button class="btn-add" title="Ajouter au panier">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div style="text-align: center; margin-top: 3rem;">
            <a href="#" class="btn btn-outline">Voir tout le catalogue</a>
        </div>
    </section>

    <section class="features">
        <div class="section-header">
            <h2>Pourquoi choisir NutriShop ?</h2>
            <p>Plus qu'une boutique, un véritable accompagnement</p>
        </div>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-brain"></i></div>
                <h3>Aide au choix intelligente</h3>
                <p>Trouvez le produit idéal selon vos objectifs (prise de masse, énergie), votre profil (âge, sexe) et vos besoins spécifiques.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background: rgba(16,185,129,0.1); color: var(--secondary);"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Qualité & Sécurité</h3>
                <p>Tous nos compléments sont certifiés, conformes aux normes de sécurité et sélectionnés auprès de fournisseurs fiables.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background: rgba(244,63,94,0.1); color: var(--accent);"><i class="fa-solid fa-truck-fast"></i></div>
                <h3>Livraison & Suivi</h3>
                <p>Suivez l'état de votre commande en temps réel. Payez en ligne de manière sécurisée ou à la livraison.</p>
            </div>
        </div>
    </section>

    <footer style="background: var(--dark-surface); padding: 3rem 5%; border-top: 1px solid var(--dark-surface-border); text-align: center; color: var(--text-muted); margin-top: auto;">
        <p>&copy; {{ date('Y') }} NutriShop. Projet de site web dynamique et professionnel MVC Laravel.</p>
    </footer>

</body>
</html>
