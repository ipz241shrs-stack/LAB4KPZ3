<?php

require_once 'LightNode.php';

class LightTextNode extends LightNode {
    private string $text;

    public function __construct(string $text) {
        $this->text = $text;
    }

    public function renderOuterHTML(): string {
        return $this->text;
    }

    public function renderInnerHTML(): string {
        return $this->text;
    }
}