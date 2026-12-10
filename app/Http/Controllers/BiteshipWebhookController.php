<?php

namespace App\Http\Controllers;

use App\Services\BiteshipService;
use App\Services\OrderShipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BiteshipWebhookController extends Controller
{
    public function handle(
        Request $request,
        BiteshipService $biteship,
        OrderShipmentService $orderShipmentService
    ): JsonResponse {
        if (!$biteship->verifyWebhookRequest($request)) {
            return response()->json(['message' => 'Invalid webhook signature'], 403);
        }

        $payload = $request->all();
        if (empty($payload) || (!isset($payload['event']) && !isset($payload['order_id']) && !isset($payload['waybill_id']) && !isset($payload['courier_tracking_id']))) {
            return response()->json(['success' => true, 'message' => 'Webhook ready']);
        }

        $shipment = $orderShipmentService->handleBiteshipWebhook($payload);

        return response()->json([
            'success' => true,
            'matched' => $shipment !== null,
            'shipment_status' => $shipment?->status,
        ]);
    }
}
