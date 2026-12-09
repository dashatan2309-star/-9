<?php
declare(strict_types=1);

trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        $html = '';
        foreach ($data as $item) {
            $html .= '<p>' . htmlspecialchars((string)$item) . '</p>';
        }
        return $html;
    }

    public function getFormat(): string
    {
        return 'HTML';
    }
}

trait PlainRenderTrait
{
    public function render(array $data): string
    {
        return implode("\n", array_map('strval', $data));
    }

    public function getFormat(): string
    {
        return 'Plain text';
    }
}

trait IdentifiableTrait
{
    abstract public function getId(): int;

    public function getLabel(): string
    {
        return 'Объект #' . $this->getId();
    }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function printLabel(): string
    {
        return $this->getLabel();
    }
}

$document = new Document(42);
$data = ['Первая строка', 'Вторая строка', 'Третья строка'];

echo "Основной формат: " . $document->getFormat() . PHP_EOL;
echo "HTML render:" . PHP_EOL;
echo $document->render($data) . PHP_EOL;

echo PHP_EOL;
echo "Альтернативный формат: " . $document->getPlainFormat() . PHP_EOL;
echo "Plain render:" . PHP_EOL;
echo $document->renderPlain($data) . PHP_EOL;

echo PHP_EOL;
echo "Метка: " . $document->printLabel() . PHP_EOL;
