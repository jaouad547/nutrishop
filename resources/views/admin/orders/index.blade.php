<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Gestion des Commandes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Commande') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Client') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Articles') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Total') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Statut') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($orders as $order)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $order->user->name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $order->user->email }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">📞 {{ $order->phone_number }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 max-w-xs truncate" title="{{ $order->shipping_address }}">📍 {{ $order->shipping_address }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside">
                                                @foreach($order->items as $item)
                                                    <li>{{ $item->quantity }}x {{ $item->product ? __($item->product->name) : __('Produit inconnu') }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600 dark:text-indigo-400">
                                            {{ number_format($order->total_price, 2) }} MAD
                                            <div class="text-xs font-normal text-gray-500 dark:text-gray-400">{{ __('payment_method.'.$order->payment_method) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($order->status === 'annulée')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ $order->statusLabel() }}</span>
                                            @else
                                                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="text-sm rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500
                                                        {{ $order->status === 'en attente de paiement' ? 'text-orange-600' : '' }}
                                                        {{ $order->status === 'payée' ? 'text-green-600' : '' }}
                                                        {{ $order->status === 'en attente' ? 'text-yellow-600' : '' }}
                                                        {{ $order->status === 'en cours de livraison' ? 'text-blue-600' : '' }}
                                                        {{ $order->status === 'livrée' ? 'text-green-600' : '' }}
                                                    ">
                                                        <option value="en attente de paiement" {{ $order->status === 'en attente de paiement' ? 'selected' : '' }}>{{ __('order_status.en attente de paiement') }}</option>
                                                        <option value="payée" {{ $order->status === 'payée' ? 'selected' : '' }}>{{ __('order_status.payée') }}</option>
                                                        <option value="en attente" {{ $order->status === 'en attente' ? 'selected' : '' }}>{{ __('order_status.en attente') }}</option>
                                                        <option value="en cours de livraison" {{ $order->status === 'en cours de livraison' ? 'selected' : '' }}>{{ __('order_status.en cours de livraison') }}</option>
                                                        <option value="livrée" {{ $order->status === 'livrée' ? 'selected' : '' }}>{{ __('order_status.livrée') }}</option>
                                                    </select>
                                                    <button type="submit" class="px-3 py-1 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-sm rounded">OK</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                                            {{ __("Aucune commande n'a encore été passée.") }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
