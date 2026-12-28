<?php
declare(strict_types=1);
require_once __DIR__ . '/PaymentMethod.php';
class CardPayment implements PaymentMethod {
    private string $last4;
    public function __construct(string $cardNumber) { $this->last4 = substr(preg_replace('/\D/', '', $cardNumber), -4); }
    public function getName(): string { return "Card *{$this->last4}"; }
    public function getFee(float $amount): float { return round($amount * 0.025, 2); }
}
