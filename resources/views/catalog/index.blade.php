<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Catalogue') }} - NutriShop</title>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Using the same variables from welcome -->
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
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body { background-color: var(--dark-bg); color: var(--text-main); min-height: 100vh; display: flex; flex-direction: column; }
        
        nav {
            background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border-bottom: 1px solid var(--dark-surface-border);
            padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100;
        }
        .logo { font-size: 1.5rem; font-weight: 800; color: var(--text-main); text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .logo span { color: var(--primary); }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { color: var(--text-muted); text-decoration: none; font-weight: 500; transition: var(--transition); }
        .nav-links a:hover, .nav-links a.active { color: var(--text-main); }
        
        .btn { background: var(--primary); color: white; border: none; padding: 0.6rem 1.5rem; border-radius: var(--radius-md); font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: var(--transition); }
        .btn:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
        .btn-outline { background: transparent; border: 1px solid var(--dark-surface-border); color: var(--text-main); }
        .btn-outline:hover { background: var(--dark-surface); border-color: var(--text-muted); }

        .catalog-container { display: flex; gap: 3rem; padding: 3rem 5%; flex-grow: 1; }
        
        /* Sidebar Filters */
        .filters { width: 250px; flex-shrink: 0; }
        .filter-box { background: var(--dark-surface); border: 1px solid var(--dark-surface-border); border-radius: var(--radius-md); padding: 1.5rem; position: sticky; top: 100px; }
        .filter-box h3 { margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--dark-surface-border); }
        .filter-list { list-style: none; }
        .filter-list li { margin-bottom: 0.5rem; }
        .filter-list a { color: var(--text-muted); text-decoration: none; display: flex; align-items: center; gap: 10px; padding: 8px; border-radius: 8px; transition: var(--transition); }
        .filter-list a:hover { background: rgba(79, 70, 229, 0.1); color: var(--primary); }
        .filter-list a.active { background: var(--primary); color: white; font-weight: bold; }

        /* Products Grid */
        .products-section { flex-grow: 1; }
        .products-header { margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; }
        
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; }
        .product-card { background: var(--dark-surface); border: 1px solid var(--dark-surface-border); border-radius: var(--radius-md); overflow: hidden; transition: var(--transition); display: flex; flex-direction: column; text-decoration: none; color: inherit; }
        .product-card:hover { transform: translateY(-8px); border-color: var(--text-muted); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3); }
        
        .product-img-wrap { position: relative; height: 220px; overflow: hidden; }
        .product-img { width: 100%; height: 100%; object-fit: cover; transition: var(--transition); }
        .product-card:hover .product-img { transform: scale(1.05); }
        .product-badge { position: absolute; top: 10px; right: 10px; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(4px); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: white; }
        
        .product-info { padding: 1.5rem; flex-grow: 1; display: flex; flex-direction: column; }
        .product-title { font-size: 1.25rem; margin-bottom: 0.5rem; }
        .product-benefits { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem; flex-grow: 1; }
        .product-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.05); }
        .product-price { font-size: 1.5rem; font-weight: 700; color: var(--secondary); }
        
        .btn-add { background: rgba(79, 70, 229, 0.1); color: var(--primary); border: 1px solid var(--primary); width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; cursor: pointer; transition: var(--transition); }
        .btn-add:hover { background: var(--primary); color: white; transform: scale(1.1); }
        
        .pagination-container { margin-top: 3rem; display: flex; justify-content: center; }
        
        @media (max-width: 900px) {
            .catalog-container { flex-direction: column; }
            .filters { width: 100%; }
            .filter-box { position: static; }
            .filter-list { display: flex; flex-wrap: wrap; gap: 10px; }
            .filter-list li { margin: 0; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="logo"><i class="fa-solid fa-leaf"></i> Nutri<span>Shop</span></a>
        <div class="nav-links">
            <a href="/">{{ __('Accueil') }}</a>
            <a href="{{ route('catalog.index') }}" class="active">{{ __('Catalogue') }}</a>
            <a href="{{ route('advisor.index') }}">{{ __('Aide au Choix') }} <i class="fa-solid fa-sparkles" style="color:var(--primary); font-size:0.8em; margin-left:2px;"></i></a>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            @include('components.language-switcher')
            <a href="{{ route('cart.index') }}" class="btn btn-outline" style="position: relative;">
                <i class="fa-solid fa-cart-shopping"></i>
                @if(session('cart') && count(session('cart')) > 0)
                    <span style="position: absolute; top: -8px; right: -8px; background: red; color: white; border-radius: 50%; padding: 2px 6px; font-size: 12px; font-weight: bold;">{{ count(session('cart')) }}</span>
                @endif
            </a>
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="btn">{{ __('Mon Espace') }}</a>
            @else
                <a href="{{ route('login') }}" class="btn">{{ __('Connexion') }}</a>
            @endauth
        </div>
    </nav>

    <div class="catalog-container">
        <aside class="filters">
            <div class="filter-box">
                <h3>{{ __('Recherche') }}</h3>
                <form action="{{ route('catalog.index') }}" method="GET" class="mb-4">
                    <input type="text" name="search" value="{{ $searchTerm ?? '' }}" placeholder="{{ __('Chercher un produit...') }}" class="w-full rounded-md border border-gray-700 bg-gray-900 text-gray-100 px-3 py-2 mb-3" />
                    <input type="hidden" name="category" value="{{ $currentCategory }}" />
                    <button type="submit" class="btn w-full justify-center">{{ __('Rechercher') }}</button>
                </form>

                <h3>{{ __('Catégories') }}</h3>
                <ul class="filter-list">
                    <li>
                        <a href="{{ route('catalog.index', request()->only('search')) }}" class="{{ empty($currentCategory) ? 'active' : '' }}">
                            <i class="fa-solid fa-border-all"></i> {{ __('Tous les produits') }}
                        </a>
                    </li>
                    @foreach($categories as $category)
                    <li>
                        <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['category' => $category->id])) }}" class="{{ $currentCategory == $category->id ? 'active' : '' }}">
                            <i class="fa-solid fa-caret-right"></i> {{ __($category->name) }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </aside>

        <main class="products-section">
            <div class="products-header">
                <h2>{{ __('Catalogue de Produits') }}</h2>
                <span style="color: var(--text-muted)">{{ $products->total() }} {{ __('résultats') }}</span>
            </div>

            <div class="product-grid">
                @forelse($products as $product)
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ __($product->name) }}" class="product-img">
                            <div class="product-badge">{{ __($product->category->name) }}</div>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title"><a href="{{ route('catalog.show', $product) }}" style="color:inherit; text-decoration:none;">{{ __($product->name) }}</a></h3>
                            <p class="product-benefits"><i class="fa-solid fa-check" style="color:var(--secondary); margin-right:5px;"></i> {{ __($product->benefits) }}</p>
                            
                            <div class="product-footer">
                                <span class="product-price">{{ number_format($product->price, 2) }} MAD</span>
                                <form action="{{ route('cart.add', $product) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn-add" title="{{ __('Ajouter au panier') }}">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 4rem; background: var(--dark-surface); border-radius: var(--radius-md);">
                        <i class="fa-solid fa-box-open" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                        <h3>{{ __('Aucun produit trouvé') }}</h3>
                        <p style="color: var(--text-muted)">{{ __('Essayez de sélectionner une autre catégorie.') }}</p>
                    </div>
                @endforelse
            </div>

            <div class="pagination-container">
                {{ $products->links() }}
            </div>
        </main>
    </div>

</body>
</html>
