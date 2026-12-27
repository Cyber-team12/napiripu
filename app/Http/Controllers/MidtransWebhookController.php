<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(
        Request $request,
        MidtransService $midtrans,
        OrderPaymentService $orderPaymentService
    ): JsonResponse {
        $payload = $request->all();

        if (! $midtrans->verifySignature($payload)) {
            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        $order = Order::where('order_number', $payload['order_id'] ?? '')->first();
        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if (isset($payload['gross_amount']) && is_numeric($payload['gross_amount'])) {
            $incomingAmount = (int) round((float) $payload['gross_amount']);
            if ($incomingAmount !== (int) $order->total) {
                return response()->json(['message' => 'Amount mismatch'], 422);
            }
        }

        $orderPaymentService->handleMidtransNotification($order, $payload);

        return response()->json(['success' => true]);
    }
}
