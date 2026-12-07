<?php

namespace App\Enums;

/**
 * Payment methods shown at checkout. All of them are SIMULATED:
 * no payment gateway is called and no card or account data is collected.
 */
enum PaymentMethod: string
{
    case BankTransfer = 'bank_transfer';
    case EWallet = 'ewallet';
    case CashOnDelivery = 'cod';

    public function label(): string
    {
        return match ($this) {
            self::BankTransfer => 'Bank transfer (simulated)',
            self::EWallet => 'E-wallet (simulated)',
            self::CashOnDelivery => 'Cash on delivery (simulated)',
        };
    }
}
