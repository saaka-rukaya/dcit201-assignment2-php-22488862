<?php
declare(strict_types=1);

// Name: Rukaya Saaka
// Student ID: 22488862
// Question 2: Inheritance

class Product
{
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(string $name, float $price, string $sku)
    {
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    final public function getSummary(): string
    {
        return "Product: {$this->name}, Price: GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percentage): void
    {
        if ($percentage < 0 || $percentage > 100) {
            throw new InvalidArgumentException("Invalid discount percentage.");
        }

        $this->price -= $this->price * ($percentage / 100);
    }
}

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must use Y-m-d format.");
        }

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getFoodSummary(): string
    {
        return parent::getSummary() . ", Expiry Date: {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getElectronicSummary(): string
    {
        return parent::getSummary() . ", Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, int $storageGB)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGB = $storageGB;
    }

    public function getPhoneSummary(): string
    {
        return parent::getElectronicSummary() . ", Storage: {$this->storageGB}GB";
    }
}
