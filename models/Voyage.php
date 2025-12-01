<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modèle représentant un voyage proposé par un conducteur.
 * Mappe la table 'fredouil.voyage'.
 */
class Voyage extends ActiveRecord
{
    /**
     * Nom de la table.
     */
    public static function tableName()
    {
        return 'fredouil.voyage';
    }

    /**
     * Règles de validation.
     */
    public function rules()
    {
        return [
            [['trajet', 'conducteur', 'tarif', 'nbplacedispo', 'heuredepart'], 'required'],
            [['trajet', 'conducteur', 'nbplacedispo', 'nbbagage', 'idtypev', 'idmarquev', 'heuredepart'], 'integer'],
            [['tarif'], 'number'],
            [['contraintes'], 'string'],
        ];
    }

    /**
     * Relation : Le voyage correspond à un trajet.
     */
    public function getTrajetRelation()
    {
        return $this->hasOne(Trajet::class, ['id' => 'trajet']);
    }

    /**
     * Relation : Le voyage est proposé par un conducteur (Internaute).
     */
    public function getConducteurRelation()
    {
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }

    /**
     * Relation : Le voyage peut avoir plusieurs réservations.
     */
    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyage' => 'id']);
    }

    /**
     * Relation : Le voyage utilise un type de véhicule.
     */
    public function getTypeVehicule()
    {
        return $this->hasOne(TypeVehicule::class, ['id' => 'idtypev']);
    }

    public function getMarqueVehicule()
    {
        return $this->hasOne(MarqueVehicule::class, ['id' => 'idmarquev']);
    }

    /**
     * Calcule l'heure d'arrivée estimée.
     * Heure départ + Durée du trajet (distance en minutes).
     * 
     * @return string Heure d'arrivée formatée
     */
    public function getHeureArrivee()
    {
        if ($this->trajetRelation) {
            $dureeMinutes = $this->trajetRelation->getDuree();
            
            // Conversion de l'heure de départ (entier) en minutes
            $departMinutes = $this->heuredepart * 60;
            
            // Calcul de l'heure d'arrivée en minutes
            $totalMinutes = $departMinutes + $dureeMinutes;
            
            // Reconversion en Heures/Minutes
            $heures = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            
            // Gestion du dépassement de minuit
            $jour = "";
            if ($heures >= 24) {
                $heures = $heures % 24;
                $jour = " (J+1)";
            }

            return sprintf("%02dh%02d%s", $heures, $minutes, $jour);
        }
        return null;
    }

    /**
     * Vérifie si le voyage est complet.
     * Complet si nb_reservations >= nbplacedispo.
     * 
     * @return bool Vrai si complet
     */
    public function estComplet()
    {
        $nbReservations = $this->getReservations()->sum('nbplaceresa') ?? 0;
        return $nbReservations >= $this->nbplacedispo;
    }

    /**
     * Récupère les voyages associés à un trajet donné.
     * 
     * @param int $idTrajet L'ID du trajet
     * @return Voyage[] Liste des voyages
     */
    public static function getVoyagesByTrajetId($idTrajet)
    {
        return self::find()
            ->where(['trajet' => $idTrajet])
            ->all();
    }
}
