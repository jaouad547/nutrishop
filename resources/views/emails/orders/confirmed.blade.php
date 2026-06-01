<x-mail::message>
# {{ __('Merci pour votre commande !') }}

{{ __('Bonjour :name,', ['name' => $order->user->name]) }}

{{ __('Votre commande #:number a bien été enregistrée.', ['number' => str_pad($order->id, 5, '0', STR_PAD_LEFT)]) }}

**{{ __('Total') }}:** {{ number_format($order->total_price, 2) }} MAD  
**{{ __('Statut') }}:** {{ __('order_status.'.$order->status) }}  
**{{ __('Adresse de livraison') }}:** {{ $order->shipping_address }}

<x-mail::button :url="route('dashboard')">
{{ __('Suivre ma commande') }}
</x-mail::button>

{{ __('Merci de votre confiance,') }}<br>
{{ config('app.name') }}
</x-mail::message>
