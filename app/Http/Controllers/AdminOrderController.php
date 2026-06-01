<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:en attente de paiement,payée,en attente,en cours de livraison,livrée,annulée'
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', __('Statut de la commande mis à jour avec succès.'));
    }
}
