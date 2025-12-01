<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modèle représentant la marque du véhicule (ex: Peugeot, Renault...).
 * Mappe la table 'fredouil.marquevehicule'.
 */
class MarqueVehicule extends ActiveRecord
{
    /**
     * Nom de la table dans le schéma fredouil.
     */
    public static function tableName()
    {
        return 'fredouil.marquevehicule';
    }

    /**
     * Règles de validation.
     */
    public function rules()
    {
        return [
            [['marquev'], 'string'],
            [['marquev'], 'required'],
        ];
    }
}
