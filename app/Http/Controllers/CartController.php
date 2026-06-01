<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmedMail;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        if ($product->stock <= 0) {
            return redirect()->back()->with('error', __('Produit en rupture de stock.'));
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            if ($cart[$product->id]['quantity'] < $product->stock) {
                $cart[$product->id]['quantity']++;
            } else {
                return redirect()->back()->with('error', __('Stock insuffisant pour augmenter la quantité.'));
            }
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', __('Produit ajouté au panier !'));
    }

    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.index')->with('success', __('Produit retiré du panier.'));
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', __('Votre panier est vide.'));
        }

        $request->validate([
            'shipping_address' => 'required|string',
            'phone_number' => 'required|string',
            'payment_method' => 'required|in:en ligne,à la livraison'
        ]);

        DB::beginTransaction();
        try {
            $total = 0;
            foreach($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            $isOnlinePayment = $request->payment_method === 'en ligne';

            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $total,
                'status' => $isOnlinePayment ? 'en attente de paiement' : 'en attente',
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->shipping_address,
                'phone_number' => $request->phone_number,
            ]);

            // Create Order Items and Update Stock
            foreach($cart as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);

                $product = Product::find($id);
                $product->stock -= $item['quantity'];
                $product->save();
            }

            session()->forget('cart');
            DB::commit();

            if ($isOnlinePayment) {
                return app(PaymentController::class)->redirectToPayment($order);
            }

            if (! $isOnlinePayment) {
                Mail::to(auth()->user())->send(new OrderConfirmedMail($order));
            }

            return redirect()->route('dashboard')->with('success', __('Commande passée avec succès ! Vous pouvez suivre son statut ici.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', __('Erreur lors de la commande : :message', ['message' => $e->getMessage()]));
        }
    }
}
