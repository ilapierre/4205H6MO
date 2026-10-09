<?php

declare(strict_types=1);

class ControleurRecit
{
    private $vue;

    public function __construct(Vue $vue)
    {
        $this->vue = $vue;
    }

    public function recits(): void
    {
        $this->vue->afficher('recits', [], 'Bookino - Récits');
    }
}
