<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Paiement en ligne (démo)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4 rounded-md bg-yellow-50 border border-yellow-200 p-4 text-yellow-800 text-sm">
                        {{ __('Mode démo — aucune carte réelle') }}
                    </div>

                    <p class="mb-2">{{ __('Commande #:number', ['number' => str_pad($order->id, 5, '0', STR_PAD_LEFT)]) }}</p>
                    <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mb-6">
                        {{ number_format($order->total_price, 2) }} MAD
                    </p>

                    <div class="flex gap-4">
                        <form action="{{ route('payment.demo.confirm', $order) }}" method="POST">
                            @csrf
                            <x-primary-button>{{ __('Confirmer le paiement') }}</x-primary-button>
                        </form>
                        <form action="{{ route('payment.demo.cancel', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-md text-sm">
                                {{ __('Annuler') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
