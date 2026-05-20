<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;

class WebhookController extends Controller
{
    public function handle(Request $request): Response
    {
        $payload   = $request->getContent();
        $signature = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $signature, $secret);
        } catch (\Throwable $e) {
            Log::warning('Stripe webhook signature failed', ['error' => $e->getMessage()]);
            return response('Invalid signature', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session   = $event->data->object;
            $reference = $session->metadata->order_reference ?? null;

            if (! $reference) return response('No reference', 200);

            DB::transaction(function () use ($session, $reference) {
                $order = Order::where('reference', $reference)->with('items')->lockForUpdate()->first();
                if (! $order || $order->status === 'paid') return;

                $order->update([
                    'status'                 => 'paid',
                    'stripe_payment_intent'  => $session->payment_intent,
                    'paid_at'                => now(),
                ]);

                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)
                        ->where('stock', '>=', $item->quantity)
                        ->decrement('stock', $item->quantity);
                }
            });
        }

        return response('ok', 200);
    }
}
