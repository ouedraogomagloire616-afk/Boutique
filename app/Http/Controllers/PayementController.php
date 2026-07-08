<?php

namespace App\Http\Controllers;

use App\Models\Payement;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PayementController extends Controller
{
     // POST /api/payments/{order}/confirm
    public function confirm(Request $request, Order $order): JsonResponse {
        abort_unless($order->buyer_id === $request->user()->id, 403, 'Non autorisé.');

        $payment = $order->payment;
        abort_unless($payment && $payment->status === 'pending', 422, 'Paiement introuvable ou déjà traité.');

        // Simulation confirmation opérateur Mobile Money
        $payment->update([
            'status'          => 'confirmed',
            'confirmed_at'    => now(),
            'transaction_ref' => strtoupper('TXN-'.substr(uniqid('',true),-8)),
        ]);

        Notification::create([
            'user_id' => $request->user()->id,
            'type'    => 'payment',
            'title'   => 'Paiement confirmé ✓',
            'body'    => number_format($payment->amount,0,',',' ').' F reçus pour la commande '.$order->order_ref,
        ]);

        Notification::create([
            'user_id' => $order->shop->owner_id,
            'type'    => 'payment',
            'title'   => 'Paiement reçu ✓',
            'body'    => number_format($payment->amount,0,',',' ').' F confirmés — commande '.$order->order_ref,
        ]);

        return $this->success(['transaction_ref' => $payment->transaction_ref], 'Paiement confirmé.');
    }
}
