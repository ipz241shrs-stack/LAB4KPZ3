<?php

require_once 'LightNode.php';
require_once 'FileSystemLoadStrategy.php';
require_once 'NetworkLoadStrategy.php';

class LightImageNode extends LightNode {
    private string $href;
    private array $cssClasses;
    private ImageLoadStrategyInterface $loadStrategy;

    public function __construct(string $href, array $cssClasses = []) {
        $this->href = $href;
        $this->cssClasses = $cssClasses;

        // Автоматичний вибір стратегії на основі формату href
        if (strpos($href, 'http://') === 0 || strpos($href, 'https://') === 0) {
            $this->loadStrategy = new NetworkLoadStrategy();
        } else {
            $this->loadStrategy = new FileSystemLoadStrategy();
        }
    }

    // Метод для динамічної зміни стратегії вручну (якщо знадобиться)
    public function setLoadStrategy(ImageLoadStrategyInterface $strategy): void {
        $this->loadStrategy = $strategy;
    }

    // Елемент сам ініціює завантаження через обрану стратегію
    public function renderImageSource(): string {
        return $this->loadStrategy->loadImage($this->href);
    }

    public function renderOuterHTML(): string {
        $classesStr = !empty($this->cssClasses) ? ' class="' . implode(' ', $this->cssClasses) . '"' : '';
        return "<img src=\"{$this->href}\"{$classesStr} />";
    }

    public function renderInnerHTML(): string {
        return ""; // У тегу img немає внутрішнього HTML
    }
}