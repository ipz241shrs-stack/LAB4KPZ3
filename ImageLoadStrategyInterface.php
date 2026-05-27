<?php

interface ImageLoadStrategyInterface {
    public function loadImage(string $href): string;
}