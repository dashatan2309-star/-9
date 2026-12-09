<?php
declare(strict_types=1);

trait DiscountableTrait
{
    protected float $discountPercent = 0.0;

    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 90) {
            throw new \InvalidArgumentException(
                "Скидка должна быть в диапазоне от 0 до 90 процентов"
            );
        }
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            "Скидка %.0f%%: %.2f руб. → %.2f руб.",
            $this->discountPercent,
            $this->getBasePrice(),
            $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(private float $price) {}

    public function getBasePrice(): float
    {
        return $this->price;
    }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(
        private float $monthlyPrice,
        private int $months
    ) {}

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }
}

$course = new Course(5000);
$course->setDiscount(15);
echo "Курс: " . $course->getDiscountInfo() . PHP_EOL;

$subscription = new Subscription(900, 3);
$subscription->setDiscount(20);
echo "Подписка: " . $subscription->getDiscountInfo() . PHP_EOL;

echo PHP_EOL;
echo "Попытка установить скидку 95%:" . PHP_EOL;
try {
    $course->setDiscount(95);
} catch (\InvalidArgumentException $e) {
    echo "Исключение: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL;
echo "Проверка class_uses():" . PHP_EOL;
print_r(class_uses($course));
print_r(class_uses($subscription));
