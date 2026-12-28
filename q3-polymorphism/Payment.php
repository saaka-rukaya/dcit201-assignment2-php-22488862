<?php
declare(strict_types=1);

// Name: Rukaya Saaka
// Student ID: 22488862
// Question 3: Polymorphism

enum Network: string
{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits and start with 0.");
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0;
    }
}

class BankTransfer implements PaymentMethod
{
    private string $bankName;

    public function __construct(string $bankName)
    {
        $this->bankName = $bankName;
    }

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $payment, float $amount): string
{
    $fee = $payment->getFee($amount);
    $total = $amount + $fee;

    return $payment->getName()
        . " | Amount: GHS " . number_format($amount, 2)
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}
