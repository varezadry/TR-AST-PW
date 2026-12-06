<?php

namespace App\Support;

/**
 * Daftar metode & kanal pembayaran untuk mode demo.
 * Mengganti gateway sungguhan nanti cukup dilakukan di OrderPaymentService.
 */
class PaymentChannels
{
    public const METHODS = [
        'virtual_account' => 'Transfer Virtual Account',
        'qris' => 'QRIS',
        'ewallet' => 'E-Wallet',
    ];

    public const CHANNELS = [
        'bca' => ['method' => 'virtual_account', 'label' => 'BCA Virtual Account', 'prefix' => '70012'],
        'bni' => ['method' => 'virtual_account', 'label' => 'BNI Virtual Account', 'prefix' => '8808'],
        'mandiri' => ['method' => 'virtual_account', 'label' => 'Mandiri Virtual Account', 'prefix' => '88908'],
        'qris' => ['method' => 'qris', 'label' => 'QRIS (semua aplikasi)', 'prefix' => 'QRIS'],
        'gopay' => ['method' => 'ewallet', 'label' => 'GoPay', 'prefix' => 'GPY'],
        'ovo' => ['method' => 'ewallet', 'label' => 'OVO', 'prefix' => 'OVO'],
        'dana' => ['method' => 'ewallet', 'label' => 'DANA', 'prefix' => 'DNA'],
    ];

    public static function keys(): array
    {
        return array_keys(self::CHANNELS);
    }

    public static function label(?string $channel): string
    {
        return self::CHANNELS[$channel]['label'] ?? '-';
    }

    public static function methodOf(string $channel): string
    {
        return self::CHANNELS[$channel]['method'];
    }

    public static function methodLabel(?string $method): string
    {
        return self::METHODS[$method] ?? '-';
    }

    public static function grouped(): array
    {
        $groups = [];

        foreach (self::CHANNELS as $key => $channel) {
            $groups[$channel['method']][$key] = $channel['label'];
        }

        return $groups;
    }

    /** Nomor VA / kode referensi tiruan, deterministik per order. */
    public static function makeReference(string $channel, int $orderId): string
    {
        $meta = self::CHANNELS[$channel];

        if ($meta['method'] === 'virtual_account') {
            return $meta['prefix'].str_pad((string) $orderId, 4, '0', STR_PAD_LEFT).random_int(1000000, 9999999);
        }

        return $meta['prefix'].'-'.str_pad((string) $orderId, 5, '0', STR_PAD_LEFT).'-'.strtoupper(bin2hex(random_bytes(3)));
    }
}
