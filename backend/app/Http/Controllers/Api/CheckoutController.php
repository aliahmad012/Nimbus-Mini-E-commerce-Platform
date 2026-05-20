<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    public function createSession(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items'           => 'required|array|min:1',
            'items.*.id'      => 'required|integer|exists:products,id',
            'items.*.qty'     => 'required|integer|min:1|max:99',
            'customer_email'  => 'required|email',
            'customer_name'   => 'required|string|max:120',
        ]);

        Stripe::setApiKey(config('services.stripe.secret'));

        $products = Product::whereIn('id', collect($validated['items'])->pluck('id'))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        if ($products->count() !== count($validated['items'])) {
            return response()->json(['error' => 'One or more products are unavailable.'], 422);
        }

        $currency  = $products->first()->currency;
        $lineItems = [];
        $subtotal  = 0;

        foreach ($validated['items'] as $item) {
            $product = $products[$item['id']];

            if ($product->stock < $item['qty']) {
                return response()->json([
                    'error' => "Insufficient stock for {$product->name}",
                ], 422);
            }

            $subtotal += $product->price_cents * $item['qty'];

            $lineItems[] = [
                'price_data' => [
                    'currency'     => $currency,
                    'unit_amount'  => $product->price_cents,
                    'product_data' => [
                        'name'        => $product->name,
                        'description' => Str::limit($product->description, 200),
                        'images'      => $product->image_url ? [$product->image_url] : [],
                    ],
                ],
                'quantity' => $item['qty'],
            ];
        }

        $order = Order::create([
            'reference'      => 'ORD-' . strtoupper(Str::random(10)),
            'customer_email' => $validated['customer_email'],
            'customer_name'  => $validated['customer_name'],
            'subtotal_cents' => $subtotal,
            'total_cents'    => $subtotal,
            'currency'       => $currency,
            'status'         => 'pending',
        ]);

        foreach ($validated['items'] as $item) {
            $product = $products[$item['id']];
            OrderItem::create([
                'order_id'         => $order->id,
                'product_id'       => $product->id,
                'name_snapshot'    => $product->name,
                'unit_price_cents' => $product->price_cents,
                'quantity'         => $item['qty'],
                'line_total_cents' => $product->price_cents * $item['qty'],
            ]);
        }

        $frontend = rtrim(config('services.stripe.frontend_url'), '/');

        $session = StripeSession::create([
            'mode'                 => 'payment',
            'line_items'           => $lineItems,
            'customer_email'       => $validated['customer_email'],
            'success_url'          => "{$frontend}/order/{$order->reference}?status=success&session_id={CHECKOUT_SESSION_ID}",
            'cancel_url'           => "{$frontend}/cart?status=cancelled",
            'metadata'             => ['order_reference' => $order->reference],
        ]);

        $order->update(['stripe_session_id' => $session->id]);

        return response()->json([
            'checkout_url' => $session->url,
            'reference'    => $order->reference,
        ]);
    }

    public function show(string $reference): JsonResponse
    {
        $order = Order::where('reference', $reference)->with('items')->firstOrFail();

        return response()->json([
            'data' => [
                'reference'      => $order->reference,
                'customer_email' => $order->customer_email,
                'customer_name'  => $order->customer_name,
                'status'         => $order->status,
                'subtotal'       => $order->subtotal_cents / 100,
                'total'          => $order->total_cents / 100,
                'currency'       => $order->currency,
                'paid_at'        => $order->paid_at,
                'items'          => $order->items->map(fn ($i) => [
                    'name'       => $i->name_snapshot,
                    'unit_price' => $i->unit_price_cents / 100,
                    'quantity'   => $i->quantity,
                    'line_total' => $i->line_total_cents / 100,
                ]),
            ],
        ]);
    }
}
