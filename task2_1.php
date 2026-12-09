<?php
declare(strict_types=1);

interface NotificationInterface
{
    public const MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface
{
    public function getChannelName(): string
    {
        return "Email";
    }

    public function send(string $recipient, string $message): bool
    {
        if (!str_contains($recipient, '@')) {
            throw new \InvalidArgumentException(
                "Получатель email должен содержать символ @"
            );
        }
        if (mb_strlen($message) > NotificationInterface::MAX_LENGTH) {
            throw new \InvalidArgumentException(
                "Превышена максимальная длина " . NotificationInterface::MAX_LENGTH . " символов"
            );
        }
        return true;
    }
}

class SmsNotification implements NotificationInterface
{
    public function getChannelName(): string
    {
        return "SMS";
    }

    public function send(string $recipient, string $message): bool
    {
        if (!str_starts_with($recipient, '+')) {
            throw new \InvalidArgumentException(
                "Номер SMS должен начинаться с символа +"
            );
        }
        if (mb_strlen($message) > 70) {
            throw new \InvalidArgumentException(
                "Превышена максимальная длина SMS: 70 символов"
            );
        }
        return true;
    }
}

class PushNotification implements NotificationInterface
{
    public function getChannelName(): string
    {
        return "Push";
    }

    public function send(string $recipient, string $message): bool
    {
        $truncated = mb_substr($message, 0, NotificationInterface::MAX_LENGTH);
        return true;
    }
}

class NotificationService
{
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        foreach ($channels as $channel) {
            $name = $channel->getChannelName();
            try {
                $channel->send($recipient, $message);
                echo sprintf("[%s] успешно%s", $name, PHP_EOL);
            } catch (\Throwable $e) {
                echo sprintf("[%s] ошибка: %s%s", $name, $e->getMessage(), PHP_EOL);
            }
        }
    }
}

$channels = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification(),
];

$service = new NotificationService();

echo "=== Короткое сообщение ===" . PHP_EOL;
$service->sendAll($channels, "user@mail.com", "Здравствуйте!");

echo PHP_EOL . "=== Короткое сообщение на некорректные получатели ===" . PHP_EOL;
$service->sendAll($channels, "89001234567", "Ваш код: 1234");

echo PHP_EOL . "=== Слишком длинное сообщение ===" . PHP_EOL;
$longMessage = str_repeat("Абракадабра ", 30);
$service->sendAll($channels, "user@mail.com", $longMessage);
