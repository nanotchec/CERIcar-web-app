<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modèle représentant un trajet (Ville départ -> Ville arrivée)
 * Mappe la table 'fredouil.trajet'
 */
class Trajet extends ActiveRecord
{
    /**
     * Nom de la table
     */
    public static function tableName()
    {
        return 'fredouil.trajet';
    }

    /**
     * Règles de validation
     */
    public function rules()
    {
        return [
            [['depart', 'arrivee', 'distance'], 'required'],
            [['depart', 'arrivee'], 'string'],
            [['distance'], 'number'],
        ];
    }

    /**
     * Récupère un objet Trajet à partir des villes de départ et d'arrivée
     * 
     * @param string $villeDep Ville de départ
     * @param string $villeArr Ville d'arrivée
     * @return Trajet|null Le trajet trouvé ou null
     */
    public static function getTrajet($villeDep, $villeArr)
    {
        return self::find()
            ->where(['depart' => $villeDep, 'arrivee' => $villeArr])
            ->one();
    }

    /**
     * Calcule la durée du trajet en minutes
     * 1 km = 1 minute.
     * 
     * @return int Durée en minutes
     */
    public function getDuree()
    {
        return $this->distance;
    }

    /**
     * Relation : Un trajet peut avoir plusieurs voyages proposés
     */
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['trajet' => 'id']);
    }
}
