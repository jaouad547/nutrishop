<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Votre Recommandation Personnalisée') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-2xl sm:rounded-2xl border border-indigo-100 dark:border-indigo-900">
                <div class="p-8">
                    <div class="text-center mb-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-500 mb-4">
                            <i class="fa-solid fa-check text-3xl"></i>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('Analyse terminée !') }}</h1>
                        <p class="text-gray-500 dark:text-gray-400 mt-2">{{ __('Basé sur vos réponses, voici le complément idéal pour vous.') }}</p>
                    </div>

                    @if($recommendedProduct)
                        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-gray-700 dark:to-gray-800 rounded-xl p-8 flex flex-col md:flex-row gap-8 items-center border border-indigo-100 dark:border-gray-600 relative overflow-hidden">
                            <div class="absolute -top-10 -right-10 text-indigo-500 opacity-10">
                                <i class="fa-solid fa-award" style="font-size: 15rem;"></i>
                            </div>

                            <div class="w-full md:w-1/3 flex-shrink-0 z-10">
                                @if($recommendedProduct->image)
                                    <img src="{{ $recommendedProduct->image }}" alt="{{ $recommendedProduct->name }}" class="w-full h-auto rounded-lg shadow-lg transform transition hover:scale-105">
                                @else
                                    <div class="w-full h-48 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center">
                                        <i class="fa-solid fa-box text-gray-400 text-4xl"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="w-full md:w-2/3 z-10">
                                <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold mb-1">
                                    {{ $recommendedProduct->category ? $recommendedProduct->category->name : 'NutriShop Premium' }}
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $recommendedProduct->name }}</h2>
                                
                                <div class="text-2xl font-black text-gray-900 dark:text-white mb-4">
                                    {{ number_format($recommendedProduct->price, 2) }} MAD
                                </div>

                                <p class="text-gray-600 dark:text-gray-300 mb-6 line-clamp-3">
                                    {{ $recommendedProduct->description ?: __('Ce produit de haute qualité est parfaitement adapté à vos besoins spécifiques.') }}
                                </p>

                                <div class="bg-white dark:bg-gray-900 rounded-lg p-4 mb-6 border-l-4 border-indigo-500 shadow-sm">
                                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm mb-1"><i class="fa-solid fa-bullseye text-indigo-500 mr-2"></i> {{ __("Pourquoi c'est le match parfait :") }}</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $recommendedProduct->benefits }}</p>
                                </div>

                                <div class="flex gap-4">
                                    <form action="{{ route('cart.add', $recommendedProduct) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg transition flex justify-center items-center gap-2">
                                            <i class="fa-solid fa-cart-plus"></i> {{ __('Ajouter au panier') }}
                                        </button>
                                    </form>
                                    <a href="{{ route('advisor.index') }}" class="px-4 py-3 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600 font-bold rounded-lg transition">
                                        <i class="fa-solid fa-rotate-right"></i> {{ __('Refaire') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400">{{ __("Désolé, nous n'avons pas pu trouver de recommandation exacte. Découvrez l'ensemble de notre catalogue !") }}</p>
                            <a href="{{ url('/') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg">{{ __('Voir les produits') }}</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
