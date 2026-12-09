<?php
declare(strict_types=1);

interface ValidatorInterface
{
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private int $minLength) {}

    public function getName(): string
    {
        return "MinLength({$this->minLength})";
    }

    public function validate(mixed $value): bool
    {
        if (!is_string($value)) {
            $this->error = "Ожидается строковое значение";
            return false;
        }
        if (mb_strlen($value) < $this->minLength) {
            $this->error = "Длина строки меньше {$this->minLength} символов";
            return false;
        }
        $this->error = '';
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(
        private int|float $min,
        private int|float $max
    ) {}

    public function getName(): string
    {
        return "Range({$this->min}; {$this->max})";
    }

    public function validate(mixed $value): bool
    {
        if (!is_numeric($value)) {
            $this->error = "Ожидается числовое значение";
            return false;
        }
        if ($value < $this->min || $value > $this->max) {
            $this->error = "Значение вне диапазона [{$this->min}; {$this->max}]";
            return false;
        }
        $this->error = '';
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function getName(): string
    {
        return "Email";
    }

    public function validate(mixed $value): bool
    {
        if (!is_string($value)) {
            $this->error = "Ожидается строковое значение";
            return false;
        }
        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->error = "Некорректный формат email";
            return false;
        }
        $this->error = '';
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }
}

function runValidation(array $validators, mixed $value): bool
{
    $allPassed = true;
    foreach ($validators as $validator) {
        $result = $validator->validate($value);
        if ($result) {
            echo sprintf("%-18s -> успешно%s", $validator->getName(), PHP_EOL);
        } else {
            echo sprintf(
                "%-18s -> ошибка: %s%s",
                $validator->getName(),
                $validator->getErrorMessage(),
                PHP_EOL
            );
            $allPassed = false;
        }
    }
    return $allPassed;
}

$loginValidator = new MinLengthValidator(5);
$ageValidator = new RangeValidator(18, 99);
$emailValidator = new EmailValidator();

echo "=== Логин 'abc' (некорректно) ===" . PHP_EOL;
runValidation([$loginValidator], 'abc');
echo PHP_EOL;

echo "=== Логин 'ivan123' (корректно) ===" . PHP_EOL;
runValidation([$loginValidator], 'ivan123');
echo PHP_EOL;

echo "=== Возраст 15 (некорректно) ===" . PHP_EOL;
runValidation([$ageValidator], 15);
echo PHP_EOL;

echo "=== Возраст 25 (корректно) ===" . PHP_EOL;
runValidation([$ageValidator], 25);
echo PHP_EOL;

echo "=== Email 'bad-email' (некорректно) ===" . PHP_EOL;
runValidation([$emailValidator], 'bad-email');
echo PHP_EOL;

echo "=== Email 'user@mail.com' (корректно) ===" . PHP_EOL;
runValidation([$emailValidator], 'user@mail.com');
echo PHP_EOL;

echo "=== Цепочка: все валидаторы на одном значении ===" . PHP_EOL;
$chain = [$loginValidator, $ageValidator, $emailValidator];
runValidation($chain, 'user@mail.com');
