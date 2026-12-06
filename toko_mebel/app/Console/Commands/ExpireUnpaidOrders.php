<?php

namespace App\Console\Commands;

use App\Services\OrderPaymentService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('orders:expire-unpaid')]
#[Description('Batalkan pesanan yang melewati batas waktu pembayaran dan kembalikan stok')]
class ExpireUnpaidOrders extends Command
{
    public function handle(OrderPaymentService $payments): int
    {
        $this->info("{$payments->expireOverdue()} pesanan kedaluwarsa dibatalkan.");

        return self::SUCCESS;
    }
}
