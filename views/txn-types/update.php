<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\TxnTypes $model */

$this->title = 'Update Txn Types: ' . $model->txn_type_id;
$this->params['breadcrumbs'][] = ['label' => 'Txn Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->txn_type_id, 'url' => ['view', 'txn_type_id' => $model->txn_type_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="txn-types-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
