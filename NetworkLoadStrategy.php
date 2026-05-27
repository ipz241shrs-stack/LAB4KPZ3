<?php

require_once 'ImageLoadStrategyInterface.php';

class NetworkLoadStrategy implements ImageLoadStrategyInterface {
    public function loadImage(string $href): string {
        // Симуляція виконання HTTP-запиту (наприклад, через cURL)
        return "[Мережеве завантаження] Виконання HTTP GET запиту за адресою: '{$href}'...";
    }
}