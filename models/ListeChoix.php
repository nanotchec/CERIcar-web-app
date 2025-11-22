<?php
namespace app\models;

class ListeChoix
{
    public array $elements = [];

    public function __construct()
    {
        $this->elements = [
            ['id' => 1, 'libelle' => 'Pomme'],
            ['id' => 2, 'libelle' => 'Poire'],
            ['id' => 3, 'libelle' => 'Banane'],
            ['id' => 4, 'libelle' => 'Fraise'],
            ['id' => 5, 'libelle' => 'Cerise'],
        ];
    }
}