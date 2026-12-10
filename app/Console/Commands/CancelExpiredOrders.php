<?php

namespace App\Console\Commands;

use App\Services\OrderPaymentService;
use Illuminate\Console\Command;

class CancelExpiredOrders extends Command
{
    protected $signature = 'orders:cancel-expired';

    protected $description = 'Cancel unpaid orders whose QRIS payment expired and restore product stock';

    public function handle(OrderPaymentService $orderPaymentService): int
    {
        $cancelled = $orderPaymentService->cancelExpiredOrders();

        $this->info("Cancelled {$cancelled} expired order(s) and restored stock.");

        return self::SUCCESS;
    }
}
