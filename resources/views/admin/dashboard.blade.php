<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Panneau d\'Administration') }}
            </h2>
            <span class="text-sm text-gray-500 dark:text-gray-400">{{ now()->format('d M Y') }}</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Products -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ __('Produits Total') }}</p>
                                <p class="text-3xl font-bold text-blue-600 dark:text-blue-300 mt-2">{{ $totalProducts }}</p>
                            </div>
                            <div class="text-4xl opacity-30">📦</div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-4">{{ $lowStockProducts }} {{ __('en stock faible') }}</p>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900 dark:to-green-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ __('Commandes Total') }}</p>
                                <p class="text-3xl font-bold text-green-600 dark:text-green-300 mt-2">{{ $totalOrders }}</p>
                            </div>
                            <div class="text-4xl opacity-30">🛒</div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-4">{{ $completedOrders }} {{ __('complétées') }}</p>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900 dark:to-purple-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-purple-500">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ __('Revenu Total') }}</p>
                                <p class="text-3xl font-bold text-purple-600 dark:text-purple-300 mt-2">{{ number_format($totalRevenue, 2) }} MAD</p>
                            </div>
                            <div class="text-4xl opacity-30">💰</div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-4">{{ __('Tous les revenus') }}</p>
                    </div>
                </div>

                <!-- Total Users -->
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900 dark:to-orange-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-orange-500">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ __('Clients Totaux') }}</p>
                                <p class="text-3xl font-bold text-orange-600 dark:text-orange-300 mt-2">{{ $totalUsers }}</p>
                            </div>
                            <div class="text-4xl opacity-30">👥</div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-4">{{ __('Utilisateurs actifs') }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Status Overview -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('État des Commandes') }}</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('En attente de paiement') }}</span>
                                <span class="inline-block bg-orange-100 text-orange-800 text-xs font-semibold px-3 py-1 rounded">{{ $pendingOrders }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('En cours de livraison') }}</span>
                                <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded">{{ $inProgressOrders }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('Livrées') }}</span>
                                <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded">{{ $completedOrders }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Categories -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('Catégories Totales') }}</h3>
                        <p class="text-4xl font-bold text-indigo-600 dark:text-indigo-400">{{ $totalCategories }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-4">{{ __('Organisées pour vos produits') }}</p>
                        <a href="{{ route('admin.categories.index') }}" class="mt-4 inline-flex text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                            {{ __('Gérer →') }}
                        </a>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('Actions Rapides') }}</h3>
                        <div class="space-y-2">
                            <a href="{{ route('admin.products.create') }}" class="block text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                                + {{ __('Ajouter un produit') }}
                            </a>
                            <a href="{{ route('admin.categories.create') }}" class="block text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                                + {{ __('Ajouter une catégorie') }}
                            </a>
                            <a href="{{ route('admin.orders.index') }}" class="block text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                                → {{ __('Voir toutes les commandes') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Management Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Gestion Produits -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                            📦 {{ __('Gestion des Produits') }}
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            {{ __('Ajouter, modifier ou supprimer des compléments alimentaires et gérer le stock.') }}
                        </p>
                        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                            {{ __('Gérer les produits') }}
                        </a>
                    </div>
                </div>

                <!-- Gestion Catégories -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                            🏷️ {{ __('Gestion des Catégories') }}
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            {{ __('Organiser les produits par catégories (Protéines, Vitamines, etc.).') }}
                        </p>
                        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                            {{ __('Gérer les catégories') }}
                        </a>
                    </div>
                </div>

                <!-- Gestion Commandes -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                            🛒 {{ __('Gestion des Commandes') }}
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            {{ __('Suivre les commandes et mettre à jour l\'état de la livraison.') }}
                        </p>
                        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                            {{ __('Gérer les commandes') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
