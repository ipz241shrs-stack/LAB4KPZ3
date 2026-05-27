<?php
header('Content-Type: text/plain; charset=utf-8');

require_once 'LightImageNode.php';

// === 1. Тест картинки з мережі Інтернет ===
echo "=== Сценарій 1: Обробка зображення з мережі ===\n";

$remoteImage = new LightImageNode(
    "https://example.com/assets/images/logo.png",
    ["img-fluid", "rounded"]
);

// Показуємо HTML код елемента
echo "HTML код: " . $remoteImage->renderOuterHTML() . "\n";
// Дивимося, яка стратегія відпрацює при завантаженні
echo "Дія: " . $remoteImage->renderImageSource() . "\n";


echo "\n" . str_repeat("-", 60) . "\n\n";


// === 2. Тест картинки з локальної файлової системи ===
echo "=== Сценарій 2: Обробка локального зображення ===\n";

$localImage = new LightImageNode(
    "assets/uploads/avatar.jpg",
    ["user-avatar"]
);

// Показуємо HTML код елемента
echo "HTML код: " . $localImage->renderOuterHTML() . "\n";
// Дивимося, яка стратегія відпрацює при завантаженні
echo "Дія: " . $localImage->renderImageSource() . "\n";


echo "\n" . str_repeat("-", 60) . "\n\n";


// === 3. Тест динамічної підміни стратегії на льоту ===
echo "=== Сценарій 3: Динамічна зміна стратегії вручну ===\n";

$dynamicImage = new LightImageNode("images/banner.png");
echo "Початкова дія: " . $dynamicImage->renderImageSource() . "\n";

// Наприклад, ми вирішили завантажити цей локальний файл через віддалений проксі-сервер
echo "Підміняємо стратегію на мережеву...\n";
$dynamicImage->setLoadStrategy(new NetworkLoadStrategy());

echo "Нова дія:      " . $dynamicImage->renderImageSource() . "\n";