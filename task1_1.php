<?php
declare(strict_types=1);

abstract class Figure
{
    abstract public function area(): float;
    abstract public function perimeter(): float;

    public function info(): string
    {
        return sprintf(
            "%s: S = %.2f, P = %.2f",
            static::class,
            $this->area(),
            $this->perimeter()
        );
    }

    public static function compareByArea(Figure $a, Figure $b): int
    {
        $areaA = $a->area();
        $areaB = $b->area();

        if ($areaA < $areaB) {
            return -1;
        }
        if ($areaA > $areaB) {
            return 1;
        }
        return 0;
    }
}

class Square extends Figure
{
    public function __construct(private float $side) {}

    public function area(): float
    {
        return $this->side * $this->side;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Triangle extends Figure
{
    public function __construct(
        private float $a,
        private float $b,
        private float $c
    ) {}

    public function area(): float
    {
        $semi = $this->perimeter() / 2;
        return sqrt(
            $semi * ($semi - $this->a) * ($semi - $this->b) * ($semi - $this->c)
        );
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }
}

class Circle extends Figure
{
    public function __construct(private float $radius) {}

    public function area(): float
    {
        return M_PI * $this->radius * $this->radius;
    }

    public function perimeter(): float
    {
        return 2 * M_PI * $this->radius;
    }
}

$figures = [
    new Circle(5),
    new Square(3),
    new Triangle(3, 4, 5),
    new Circle(2),
    new Square(7),
    new Triangle(6, 8, 10),
];

usort($figures, [Figure::class, 'compareByArea']);

echo "Фигуры, отсортированные по площади:" . PHP_EOL;
foreach ($figures as $figure) {
    echo $figure->info() . PHP_EOL;
}

echo PHP_EOL;
try {
    $figure = new Figure();
} catch (\Error $e) {
    echo "Попытка new Figure(): " . $e->getMessage() . PHP_EOL;
}
