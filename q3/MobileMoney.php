<?php
declare(strict_types=1);
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
class MobileMoney implements PaymentMethod {
    public function __construct(private Network $network, private string $phone) {
        if (!preg_match('/^0\d{9}$/', $this->phone)) throw new InvalidArgumentException('Invalid phone.');
    }
    public function getName(): string { return "MoMo ({$this->network->value} {$this->phone})"; }
    public function getFee(float $amount): float { return round($amount * 0.01, 2); }
}
