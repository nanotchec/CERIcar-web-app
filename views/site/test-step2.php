<?php

/** @var yii\web\View $this */
/** @var app\models\Internaute|null $user */

use yii\helpers\Html;

$this->title = 'Test Étape 2';
?>
<div class="site-test-step2">
    <h1>Test Étape 2 : Affichage des données</h1>

    <?php if ($user): ?>
        <h2>Informations de l'internaute</h2>
        <ul>
            <li><strong>ID :</strong> <?= Html::encode($user->id) ?></li>
            <li><strong>Nom :</strong> <?= Html::encode($user->nom) ?></li>
            <li><strong>Prénom :</strong> <?= Html::encode($user->prenom) ?></li>
            <li><strong>Pseudo :</strong> <?= Html::encode($user->pseudo) ?></li>
            <li><strong>Email :</strong> <?= Html::encode($user->mail) ?></li>
            <li><strong>Numéro de permis :</strong> <?= Html::encode($user->permis) ?></li>
        </ul>

        <?php if ($user->permis): ?>
            <h2>Voyages proposés (Conducteur)</h2>
            <?php $voyages = $user->getVoyagesProposes()->all(); ?>
            <?php if (count($voyages) > 0): ?>
                <ul>
                    <?php foreach ($voyages as $voyage): ?>
                        <li>
                            <strong>Voyage #<?= $voyage->id ?></strong><br>
                            Conducteur : <?= Html::encode($voyage->conducteurRelation->prenom) ?> <?= Html::encode($voyage->conducteurRelation->nom) ?><br>
                            Trajet : <?= $voyage->trajetRelation ? (Html::encode($voyage->trajetRelation->depart) . ' -> ' . Html::encode($voyage->trajetRelation->arrivee) . ' (' . $voyage->trajetRelation->distance . ' km)') : ('<span style="color:red">Trajet introuvable (ID: ' . $voyage->trajet . ')</span>') ?><br>
                            Heure de départ : <?= Html::encode($voyage->heuredepart) ?>h<br>
                            Heure d'arrivée (estimée) : <?= Html::encode($voyage->heureArrivee) ?><br>
                            Tarif : <?= Html::encode($voyage->tarif) ?> €/km/pers<br>
                            Places max : <?= Html::encode($voyage->nbplacedispo) ?><br>
                            Véhicule : <?= $voyage->marqueVehicule ? Html::encode($voyage->marqueVehicule->marquev) : 'N/A' ?> (<?= $voyage->typeVehicule ? Html::encode($voyage->typeVehicule->typev) : 'N/A' ?>)<br>
                            Contraintes : <?= Html::encode($voyage->contraintes) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Aucun voyage proposé.</p>
            <?php endif; ?>
        <?php endif; ?>

        <h2>Réservations effectuées (Passager)</h2>
        <?php $reservations = $user->getReservations()->all(); ?>
        <?php if (count($reservations) > 0): ?>
            <ul>
                <?php foreach ($reservations as $reservation): ?>
                    <li>
                        <strong>Réservation #<?= $reservation->id ?></strong><br>
                        Date de réservation : <?= isset($reservation->date_reservation) ? Html::encode($reservation->date_reservation) : 'N/A' ?><br>
                        Voyage concerné : <br>
                        - Conducteur : <?= Html::encode($reservation->voyageRelation->conducteurRelation->prenom) ?> <?= Html::encode($reservation->voyageRelation->conducteurRelation->nom) ?><br>
                        - Trajet : <?= $reservation->voyageRelation && $reservation->voyageRelation->trajetRelation ? (Html::encode($reservation->voyageRelation->trajetRelation->depart) . ' -> ' . Html::encode($reservation->voyageRelation->trajetRelation->arrivee)) : 'N/A' ?><br>
                        - Départ : <?= Html::encode($reservation->voyageRelation->heuredepart) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Aucune réservation effectuée.</p>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert alert-danger">
            L'utilisateur "Fourmi" n'a pas été trouvé dans la base de données.
        </div>
    <?php endif; ?>
</div>
