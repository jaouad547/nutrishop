<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Votre Panier') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(empty($cart))
                        <div class="text-center py-8">
                            <i class="fa-solid fa-cart-arrow-down text-gray-400 text-5xl mb-4"></i>
                            <p class="text-lg text-gray-500">{{ __('Votre panier est actuellement vide.') }}</p>
                            <a href="{{ url('/') }}" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">{{ __('Retour à la boutique') }}</a>
                        </div>
                    @else
                        <div class="overflow-x-auto mb-6">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Produit') }}</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Prix') }}</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantité') }}</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Sous-total') }}</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($cart as $id => $item)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap flex items-center">
                                                @if($item['image'])
                                                    <img src="{{ $item['image'] }}" class="h-12 w-12 rounded-md object-cover mr-4" alt="{{ $item['name'] }}">
                                                @endif
                                                <span class="font-medium text-gray-900 dark:text-gray-100">{{ $item['name'] }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($item['price'], 2) }} MAD</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $item['quantity'] }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap font-semibold">{{ number_format($item['price'] * $item['quantity'], 2) }} MAD</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700" title="{{ __('Retirer') }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-right font-bold text-lg">{{ __('Total :') }}</td>
                                        <td class="px-6 py-4 font-bold text-lg text-indigo-600 dark:text-indigo-400">{{ number_format($total, 2) }} MAD</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Formulaire de commande -->
                        <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-8">
                            <h3 class="text-xl font-semibold mb-4">{{ __('Informations de livraison') }}</h3>
                            @auth
                                <form action="{{ route('cart.checkout') }}" method="POST">
                                    @csrf
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <x-input-label for="shipping_address" :value="__('Adresse de livraison complète')" />
                                            <textarea id="shipping_address" name="shipping_address" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>{{ auth()->user()->address }}</textarea>
                                        </div>
                                        <div>
                                            <div class="mb-4">
                                                <x-input-label for="phone_number" :value="__('Numéro de téléphone')" />
                                                <x-text-input id="phone_number" name="phone_number" type="text" class="mt-1 block w-full" :value="auth()->user()->phone" required />
                                            </div>
                                            <div>
                                                <x-input-label for="payment_method" :value="__('Méthode de paiement')" />
                                                <select id="payment_method" name="payment_method" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                                    <option value="en ligne">{{ __('Carte bancaire (En ligne)') }}</option>
                                                    <option value="à la livraison">{{ __('Paiement à la livraison') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-6 flex justify-end">
                                        <x-primary-button class="ml-4 text-lg px-6 py-3">
                                            {{ __('Valider la commande') }}
                                        </x-primary-button>
                                    </div>
                                </form>
                            @else
                                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-yellow-700">
                                                {{ __('Vous devez être connecté pour valider votre commande.') }}
                                                <a href="{{ route('login') }}" class="font-medium underline text-yellow-700 hover:text-yellow-600">{{ __('Se connecter') }}</a>
                                                ou
                                                <a href="{{ route('register') }}" class="font-medium underline text-yellow-700 hover:text-yellow-600">{{ __('Créer un compte') }}</a>.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
