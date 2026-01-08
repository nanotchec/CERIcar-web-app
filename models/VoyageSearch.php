<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * VoyageSearch représente le modèle derrière le formulaire de recherche de voyages.
 * Ce n'est pas une table en base de données, c'est juste pour gérer la saisie utilisateur.
 */
class VoyageSearch extends Model
{
    public $depart;
    public $arrivee;
    public $nb_voyageurs;

    /**
     * Règles de validation pour le formulaire.
     */
    public function rules()
    {
        return [
            [['depart', 'arrivee', 'nb_voyageurs'], 'required'],
            // Nettoyage des espaces 
            [['depart', 'arrivee'], 'trim'],
            [['depart', 'arrivee'], 'string'],
            // Le nombre de voyageurs doit être positif
            [['nb_voyageurs'], 'integer', 'min' => 1],
        ];
    }

    /**
     * Labels des attributs (pour l'affichage dans le formulaire).
     */
    public function attributeLabels()
    {
        return [
            'depart' => 'Ville de départ',
            'arrivee' => 'Ville d\'arrivée',
            'nb_voyageurs' => 'Nombre de voyageurs',
        ];
    }

    /**
     * Effectue la recherche des voyages correspondant aux critères.
     * 
     * @return ActiveDataProvider
     */
    public function search()
    {
        // Requête Voyages + jointure Trajet (alias explicite)
        $query = Voyage::find()->joinWith(['trajetRelation' => function($q) {
            $q->from(['trajet' => 'fredouil.trajet']);
        }]);

        // Sous-requête pour le total de places réservées
        $subQuery = '(SELECT COALESCE(SUM(nbplaceresa), 0) FROM fredouil.reservation WHERE voyage = fredouil.voyage.id)';
        
        $query->andFilterWhere(['ilike', 'trajet.depart', $this->depart])
              ->andFilterWhere(['ilike', 'trajet.arrivee', $this->arrivee]);

        $query->andWhere(['>=', 'nbplacedispo', $this->nb_voyageurs]);

        $query->orderBy(['tarif' => SORT_ASC]);

        // DataProvider pour l'affichage list avec yii
        return new ActiveDataProvider([
            'query' => $query,
        ]);
    }
}
