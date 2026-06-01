<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mon Espace Client') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-2">{{ __('Bienvenue, :name ! 👋', ['name' => auth()->user()->name]) }}</h3>
                    <p class="text-gray-500 dark:text-gray-400">{{ __("Retrouvez ici l'historique de vos commandes et le suivi de vos livraisons.") }}</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        {{ __('Mes Commandes') }}
                    </h3>

                    @if($orders->isEmpty())
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400 mb-4">{{ __("Vous n'avez passé aucune commande pour le moment.") }}</p>
                            <a href="{{ url('/') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                                {{ __('Découvrir nos produits') }}
                            </a>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($orders as $order)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Commande passée le') }}</p>
                                            <p class="font-medium">{{ $order->created_at->format('d M Y H:i') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Total') }}</p>
                                            <p class="font-medium text-indigo-600 dark:text-indigo-400">{{ number_format($order->total_price, 2) }} MAD</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('N° Commande') }}</p>
                                            <p class="font-medium">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                                        </div>
                                        <div>
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $order->status === 'livrée' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $order->status === 'payée' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $order->status === 'en cours de livraison' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $order->status === 'en attente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $order->status === 'en attente de paiement' ? 'bg-orange-100 text-orange-800' : '' }}
                                                {{ $order->status === 'annulée' ? 'bg-red-100 text-red-800' : '' }}
                                            ">
                                                {{ $order->statusLabel() }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-6">
                                        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                                            @foreach($order->items as $item)
                                                <li class="py-4 flex">
                                                    @if($item->product && $item->product->image)
                                                        <img class="h-16 w-16 rounded object-cover mr-4" src="{{ $item->product->image }}" alt="{{ __($item->product->name) }}">
                                                    @else
                                                        <div class="h-16 w-16 rounded bg-gray-200 dark:bg-gray-600 mr-4 flex items-center justify-center">
                                                            <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                    <div class="flex-1 flex flex-col">
                                                        <div>
                                                            <div class="flex justify-between text-base font-medium text-gray-900 dark:text-gray-100">
                                                                <h3>{{ $item->product ? __($item->product->name) : __('Produit supprimé') }}</h3>
                                                                <p class="ml-4">{{ number_format($item->price, 2) }} MAD</p>
                                                            </div>
                                                        </div>
                                                        <div class="flex-1 flex items-end justify-between text-sm">
                                                            <p class="text-gray-500 dark:text-gray-400">{{ __('Qté:') }} {{ $item->quantity }}</p>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                            <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">{{ __('Informations de livraison :') }}</h4>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">📍 {{ $order->shipping_address }}</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">📞 {{ $order->phone_number }}</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">💳 {{ __('payment_method.'.$order->payment_method) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
