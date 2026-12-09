<?php
declare(strict_types=1);

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price
    ) {}

    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }
}

class Book extends Product
{
    public function getCategory(): string
    {
        return "Книги";
    }

    public function getDeliveryCost(): float
    {
        return $this->price >= 1000 ? 0.0 : 300.0;
    }
}

class Appliance extends Product
{
    public function getCategory(): string
    {
        return "Бытовая техника";
    }

    public function getDeliveryCost(): float
    {
        return max($this->price * 0.05, 500.0);
    }
}

class DigitalProduct extends Product
{
    public function getCategory(): string
    {
        return "Цифровой товар";
    }

    public function getDeliveryCost(): float
    {
        return 0.0;
    }
}

function printCart(array $products): void
{
    $total = 0.0;
    foreach ($products as $product) {
        $delivery = $product->getDeliveryCost();
        $totalPrice = $product->getTotalPrice();
        $total += $totalPrice;

        printf(
            "%-22s | %-16s | цена: %8.2f руб. | доставка: %7.2f руб. | итог: %8.2f руб." . PHP_EOL,
            $product->getTitle(),
            $product->getCategory(),
            $product->getPrice(),
            $delivery,
            $totalPrice
        );
    }
    printf(str_repeat("-", 90) . PHP_EOL);
    printf("Общая сумма корзины: %8.2f руб." . PHP_EOL, $total);
}

$cart = [
    new Book("PHP за 30 дней", 1200),
    new Book("Справочник по ООП", 600),
    new Appliance("Пылесос X200", 8000),
    new DigitalProduct("Электронный курс по PHP", 500),
];

printCart($cart);
