<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modèle représentant une réservation effectuée par un internaute sur un voyage.
 * Mappe la table 'fredouil.reservation'.
 */
class Reservation extends ActiveRecord
{
    /**
     * Nom de la table.
     */
    public static function tableName()
    {
        return 'fredouil.reservation';
    }

    /**
     * Règles de validation.
     */
    public function rules()
    {
        return [
            [['voyageur', 'voyage', 'nbplaceresa'], 'required'],
            [['voyageur', 'voyage', 'nbplaceresa'], 'integer'],
        ];
    }

    /**
     * Relation : La réservation est faite par un passager (Internaute).
     */
    public function getPassager()
    {
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']);
    }

    /**
     * Relation : La réservation concerne un voyage.
     */
    public function getVoyageRelation()
    {
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    /**
     * Récupère les réservations pour un voyage donné.
     * 
     * @param int $idVoyage L'ID du voyage
     * @return Reservation[] Liste des réservations
     */
    public static function getReservationsByVoyageId($idVoyage)
    {
        return self::find()
            ->where(['voyage' => $idVoyage])
            ->all();
    }
}
