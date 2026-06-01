<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmedMail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;
use Stripe\Webhook;

class PaymentController extends Controller
{
    public function redirectToPayment(Order $order)
    {
        $this->authorizeOrder($order);

        if (config('services.stripe.secret')) {
            return $this->redirectToStripeCheckout($order);
        }

        return redirect()->route('payment.demo', $order);
    }

    public function demo(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status !== 'en attente de paiement') {
            return redirect()->route('dashboard');
        }

        return view('payment.demo', compact('order'));
    }

    public function confirmDemo(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status === 'en attente de paiement') {
            $order->update(['status' => 'payée']);
            $this->sendOrderConfirmation($order);
        }

        return redirect()->route('dashboard')->with('success', __('Paiement confirmé ! Votre commande est en cours de traitement.'));
    }

    public function cancelDemo(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status === 'en attente de paiement') {
            $order->cancel();
        }

        return redirect()->route('dashboard')->with('error', __('Paiement annulé. Votre commande a été annulée et le stock a été restauré.'));
    }

    public function stripeSuccess(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (! $sessionId) {
            return redirect()->route('dashboard')->with('error', __('Session de paiement invalide.'));
        }

        $order = Order::where('stripe_session_id', $sessionId)->first();

        if (! $order || $order->user_id !== auth()->id()) {
            return redirect()->route('dashboard')->with('error', __('Commande introuvable.'));
        }

        if ($order->status === 'en attente de paiement') {
            $order->update(['status' => 'payée']);
            $this->sendOrderConfirmation($order);
        }

        return redirect()->route('dashboard')->with('success', __('Paiement confirmé ! Votre commande est en cours de traitement.'));
    }

    public function stripeCancel(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status === 'en attente de paiement') {
            $order->cancel();
        }

        return redirect()->route('dashboard')->with('error', __('Paiement annulé. Votre commande a été annulée et le stock a été restauré.'));
    }

    public function stripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('services.stripe.webhook_secret');

        if (! $webhookSecret) {
            return response('Webhook secret not configured', 400);
        }

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (\Exception $e) {
            return response('Invalid payload', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $order = Order::where('stripe_session_id', $session->id)->first();

            if ($order && $order->status === 'en attente de paiement') {
                $order->update(['status' => 'payée']);
                $this->sendOrderConfirmation($order);
            }
        }

        return response('OK', 200);
    }

    protected function redirectToStripeCheckout(Order $order)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'mad',
                    'product_data' => [
                        'name' => __('Commande NutriShop #:number', [
                            'number' => str_pad($order->id, 5, '0', STR_PAD_LEFT),
                        ]),
                    ],
                    'unit_amount' => (int) round($order->total_price * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.stripe.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('payment.stripe.cancel', $order),
            'metadata' => [
                'order_id' => $order->id,
            ],
        ]);

        $order->update(['stripe_session_id' => $session->id]);

        return redirect($session->url);
    }

    protected function authorizeOrder(Order $order): void
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
    }

    protected function sendOrderConfirmation(Order $order): void
    {
        $order->loadMissing('user');
        Mail::to($order->user)->send(new OrderConfirmedMail($order));
    }
}
