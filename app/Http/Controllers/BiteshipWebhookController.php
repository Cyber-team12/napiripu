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
        $payload = $request->all();

        // Allow empty installation ping from Biteship dashboard before secret is enforced (performs zero DB writes)
        if (empty($payload)) {
            if ($biteship->hasWebhookSecretConfigured() && !$biteship->verifyWebhookRequest($request)) {
                return response()->json(['message' => 'Invalid webhook signature'], 403);
            }

            return response()->json(['success' => true, 'message' => 'Webhook ready']);
        }

        if (!$biteship->verifyWebhookRequest($request)) {
            return response()->json(['message' => 'Invalid webhook signature'], 403);
        }

        $shipment = $orderShipmentService->handleBiteshipWebhook($payload);

        return response()->json([
            'success' => true,
            'matched' => $shipment !== null,
            'shipment_status' => $shipment?->status,
        ]);
    }
}
