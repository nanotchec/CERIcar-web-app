<?php
use yii\helpers\Html;

$this->title = 'Confirmation de réservation';
?>
<div class="voyage-confirmation">
    <div class="alert alert-success">
        <h1><i class="fas fa-check-circle"></i> Félicitations !</h1>
        <p>Votre réservation a été enregistrée avec succès.</p>
    </div>

    <div class="card">
        <div class="card-body">
            <h3>Détails du voyage</h3>
            <p>
                <strong>Départ :</strong> <?= Html::encode($voyage->trajetRelation->depart) ?><br>
                <strong>Arrivée :</strong> <?= Html::encode($voyage->trajetRelation->arrivee) ?><br>
                <strong>Heure de départ :</strong> <?= Html::encode($voyage->heuredepart) ?>h<br>
                <strong>Conducteur :</strong> <?= Html::encode($voyage->conducteurRelation->pseudo) ?>
            </p>
            <hr>
            <p>
                <strong>Numéro de réservation :</strong> #<?= $reservation->id ?><br>
                <strong>Nombre de places :</strong> <?= $reservation->nbplaceresa ?>
            </p>
        </div>
    </div>

    <p style="margin-top: 20px;">
        <?= Html::a('Retour à la recherche', ['index'], ['class' => 'btn btn-primary']) ?>
    </p>
</div>
