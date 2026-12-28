<?php
declare(strict_types=1);
require_once __DIR__ . '/Product.php';
class FoodItem extends Product {
    public function __construct(string $name, float $price, string $sku, private string $expiryDate) { parent::__construct($name, $price, $sku); }
    public function isExpired(string $today): bool { return DateTimeImmutable::createFromFormat('Y-m-d', $today) > DateTimeImmutable::createFromFormat('Y-m-d', $this->expiryDate); }
    public function getSummaryWithExpiry(): string { return $this->getSummary() . " [Exp: {$this->expiryDate}]"; }
}
