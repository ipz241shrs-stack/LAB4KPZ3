<?php

require_once 'ImageLoadStrategyInterface.php';

class FileSystemLoadStrategy implements ImageLoadStrategyInterface {
    public function loadImage(string $href): string {
        // Симуляція зчитування бінарних даних або перевірки файлу на диску
        return "[Локальне завантаження] Зчитування файлу '{$href}' з диска服务器...";
    }
}