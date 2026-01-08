<?php

use yii\helpers\Html;

/** @var yii\data\ActiveDataProvider|null $dataProvider */
/** @var app\models\VoyageSearch $searchModel */
?>

<?php if ($dataProvider): ?>
    

    <?php if ($dataProvider->count > 0): ?>
        <h2>Resultats de la recherche</h2>
        <div class="list-group">
            <?php foreach ($dataProvider->getModels() as $voyage): ?>
                <?php
                    $reservedPlaces = (int) $voyage->getReservations()->sum('nbplaceresa');
                    $placesRestantes = $voyage->nbplacedispo - $reservedPlaces;
                    $estComplet = $placesRestantes < $searchModel->nb_voyageurs;
                    $coutTotal = $voyage->tarif * $voyage->trajetRelation->distance * $searchModel->nb_voyageurs;
                ?>

                <div class="list-group-item <?= $estComplet ? 'list-group-item-danger' : '' ?>">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">
                            <?= Html::encode($voyage->trajetRelation->depart) ?>
                            <i class="fas fa-arrow-right"></i>
                            <?= Html::encode($voyage->trajetRelation->arrivee) ?>
                        </h5>
                        <small>Depart : <?= Html::encode($voyage->heuredepart) ?>h</small>
                    </div>
                    <p class="mb-1">
                        Conducteur : <?= Html::encode($voyage->conducteurRelation->pseudo) ?><br>
                        Vehicule : <?= Html::encode($voyage->marqueVehicule->marquev) ?> (<?= Html::encode($voyage->typeVehicule->typev) ?>)<br>
                        Tarif unitaire : <?= $voyage->tarif ?> €/km<br>
                        Duree : <?= $voyage->trajetRelation->distance ?> minutes<br>
                        Capacite : <?= (int) $voyage->nbplacedispo ?> place(s)<br>
                        Places restantes : <?= (int) $placesRestantes ?> place(s)
                    </p>
                    <div class="d-flex w-100 justify-content-between align-items-end">
                        <div>
                            <strong>Cout total pour <?= $searchModel->nb_voyageurs ?> personne(s) : <?= number_format($coutTotal, 2) ?> €</strong>
                        </div>
                        <?php if ($estComplet): ?>
                            <span class="badge bg-danger">Complet / Pas assez de places</span>
                        <?php else: ?>
                            <?= Html::a('Reserver', ['reserver', 'id' => $voyage->id], [
                                'class' => 'btn btn-success btn-sm',
                                'data' => [
                                    'confirm' => 'Etes-vous sur de vouloir reserver ce voyage ?',
                                    'method' => 'post',
                                ],
                            ]) ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
    
    <?php endif; ?>
<?php endif; ?>
