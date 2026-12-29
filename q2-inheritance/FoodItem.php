<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 2: Inheritance (Campus Shop Products)

declare(strict_types=1);

require_once 'Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Expiry Date: " . $this->expiryDate;
    }
}