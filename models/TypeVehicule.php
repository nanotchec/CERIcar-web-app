<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modèle représentant le type de véhicule (ex: Citadine, SUV...).
 * Mappe la table 'fredouil.typevehicule'.
 */
class TypeVehicule extends ActiveRecord
{

    public static function tableName()
    {
        return 'fredouil.typevehicule';
    }


    public function rules()
    {
        return [
            [['typev'], 'string'],
            [['typev'], 'required'],
        ];
    }
}
