<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;


echo Html::tag('h1', Html::encode($message));

$donnees = ArrayHelper::map($modele->elements, 'id', 'libelle');

echo Html::dropDownList(
    'fruit',          
    null,             
    $donnees,         
    ['prompt' => '— Choisissez un fruit —', 'id' => 'liste-fruits'] // options HTML
);