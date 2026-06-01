<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __($product->name) }} - NutriShop</title>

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
        
        .btn { background: var(--primary); color: white; border: none; padding: 0.8rem 2rem; border-radius: var(--radius-md); font-weight: 600; font-size: 1.1rem; cursor: pointer; text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 10px; transition: var(--transition); width: 100%; }
        .btn:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
        .btn-outline { background: transparent; border: 1px solid var(--dark-surface-border); color: var(--text-main); width: auto; padding: 0.6rem 1.5rem; }
        .btn-outline:hover { background: var(--dark-surface); border-color: var(--text-muted); }

        .product-detail-container { padding: 4rem 5%; flex-grow: 1; max-width: 1200px; margin: 0 auto; width: 100%; }
        .breadcrumb { margin-bottom: 2rem; color: var(--text-muted); }
        .breadcrumb a { color: var(--primary); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }

        .product-content { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; background: var(--dark-surface); border: 1px solid var(--dark-surface-border); border-radius: 24px; padding: 3rem; }
        
        .product-image-container { border-radius: var(--radius-md); overflow: hidden; background: #000; display: flex; align-items: center; justify-content: center; }
        .product-image { width: 100%; height: auto; max-height: 500px; object-fit: contain; }
        
        .product-details { display: flex; flex-direction: column; }
        .product-badge { display: inline-block; background: rgba(79, 70, 229, 0.1); color: var(--primary); padding: 5px 15px; border-radius: 20px; font-weight: 600; font-size: 0.9rem; margin-bottom: 1rem; border: 1px solid var(--primary); }
        .product-title { font-size: 2.5rem; margin-bottom: 1rem; line-height: 1.2; }
        .product-price { font-size: 2rem; font-weight: 800; color: var(--secondary); margin-bottom: 2rem; }
        
        .product-description { color: var(--text-muted); line-height: 1.7; margin-bottom: 2rem; font-size: 1.1rem; }
        .product-benefits { margin-bottom: 2rem; padding: 1.5rem; background: rgba(15, 23, 42, 0.5); border-radius: var(--radius-md); border-left: 4px solid var(--primary); }
        .product-benefits h4 { margin-bottom: 0.5rem; color: var(--text-main); }
        .product-benefits p { color: var(--text-muted); margin: 0; }

        .stock-status { margin-bottom: 2rem; display: flex; align-items: center; gap: 10px; font-weight: 600; }
        .in-stock { color: var(--secondary); }
        .out-stock { color: var(--accent); }

        .action-box { margin-top: auto; padding-top: 2rem; border-top: 1px solid var(--dark-surface-border); }

        /* Related products */
        .related-section { margin-top: 5rem; }
        .related-section h3 { font-size: 1.8rem; margin-bottom: 2rem; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 2rem; }
        
        /* Mini product card */
        .mini-card { background: var(--dark-surface); border: 1px solid var(--dark-surface-border); border-radius: var(--radius-md); overflow: hidden; transition: var(--transition); text-decoration: none; color: inherit; display: block; }
        .mini-card:hover { transform: translateY(-5px); border-color: var(--primary); }
        .mini-img { width: 100%; height: 180px; object-fit: cover; }
        .mini-info { padding: 1rem; }
        .mini-title { font-size: 1.1rem; margin-bottom: 0.5rem; }
        .mini-price { color: var(--secondary); font-weight: 700; }

        @media (max-width: 900px) {
            .product-content { grid-template-columns: 1fr; padding: 1.5rem; gap: 2rem; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="logo"><i class="fa-solid fa-leaf"></i> Nutri<span>Shop</span></a>
        <div class="nav-links">
            <a href="/">{{ __('Accueil') }}</a>
            <a href="{{ route('catalog.index') }}" class="active">{{ __('Catalogue') }}</a>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            @include('components.language-switcher')
            <a href="{{ route('cart.index') }}" class="btn btn-outline" style="position: relative;">
                <i class="fa-solid fa-cart-shopping"></i>
                @if(session('cart') && count(session('cart')) > 0)
                    <span style="position: absolute; top: -8px; right: -8px; background: red; color: white; border-radius: 50%; padding: 2px 6px; font-size: 12px; font-weight: bold;">{{ count(session('cart')) }}</span>
                @endif
            </a>
        </div>
    </nav>

    <div class="product-detail-container">
        <div class="breadcrumb">
            <a href="/">{{ __('Accueil') }}</a> > <a href="{{ route('catalog.index') }}">{{ __('Catalogue') }}</a> > <a href="{{ route('catalog.index', ['category' => $product->category_id]) }}">{{ __($product->category->name) }}</a> > {{ __($product->name) }}
        </div>

        <div class="product-content">
            <div class="product-image-container">
                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ __($product->name) }}" class="product-image">
            </div>
            
            <div class="product-details">
                <div>
                    <span class="product-badge">{{ __($product->category->name) }}</span>
                    <h1 class="product-title">{{ __($product->name) }}</h1>
                    <div class="product-price">{{ number_format($product->price, 2) }} MAD</div>
                </div>
                
                <div class="product-description">
                    {{ __($product->description ?? 'This high-quality product is designed to help you reach your fitness and wellness goals. Crafted from the best ingredients selected with care.') }}
                </div>
                
                <div class="product-benefits">
                    <h4><i class="fa-solid fa-star" style="color: #FBBF24; margin-right: 5px;"></i> {{ __('Bénéfices principaux') }}</h4>
                    <p>{{ __($product->benefits) }}</p>
                </div>

                <div class="stock-status">
                    @if($product->stock > 0)
                        <i class="fa-solid fa-check-circle in-stock"></i> <span class="in-stock">{{ __('En stock') }} ({{ $product->stock }} {{ __('unités') }})</span>
                    @else
                        <i class="fa-solid fa-times-circle out-stock"></i> <span class="out-stock">{{ __('Rupture de stock temporaire') }}</span>
                    @endif
                </div>

                <div class="action-box">
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn" {{ $product->stock <= 0 ? 'disabled' : '' }} style="{{ $product->stock <= 0 ? 'opacity: 0.5; cursor: not-allowed;' : '' }}">
                            <i class="fa-solid fa-cart-plus"></i> {{ __('Ajouter au panier') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @if($relatedProducts->count() > 0)
        <div class="related-section">
            <h3>{{ __('Dans la même catégorie') }}</h3>
            <div class="related-grid">
                @foreach($relatedProducts as $related)
                <a href="{{ route('catalog.show', $related) }}" class="mini-card">
                    <img src="{{ Str::startsWith($related->image, 'http') ? $related->image : asset($related->image) }}" alt="{{ __($related->name) }}" class="mini-img">
                    <div class="mini-info">
                        <h4 class="mini-title">{{ __($related->name) }}</h4>
                        <div class="mini-price">{{ number_format($related->price, 2) }} MAD</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

</body>
</html>
