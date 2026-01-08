<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\VoyageSearch $searchModel */
/** @var yii\data\ActiveDataProvider|null $dataProvider */

$this->title = 'Rechercher un voyage';
?>
<div class="voyage-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="voyage-search card shadow-sm mb-4">
        <div class="card-body">
        <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get', 
            'id' => 'search-form',
        ]); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($searchModel, 'depart')->textInput(['placeholder' => 'Ex: Paris']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($searchModel, 'arrivee')->textInput(['placeholder' => 'Ex: Lyon']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($searchModel, 'nb_voyageurs')->input('number', ['min' => 1, 'value' => 1]) ?>
            </div>

        </div>

            <div class="form-group">
                <?= Html::submitButton('Rechercher', ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Reinitialiser', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <div id="results-container">
        <?= $this->render('_results', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
        ]) ?>
    </div>

</div>

<?php
$ajaxUrl = \yii\helpers\Url::to(['index']);
$this->registerJsFile('@web/js/voyage-search.js', [
    'depends' => [\yii\web\YiiAsset::class],
]);
?>
