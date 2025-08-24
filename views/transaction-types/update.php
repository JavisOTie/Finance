<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\TransactionTypes $model */

$this->title = 'Update Transaction Types: ' . $model->transaction_type_id;
$this->params['breadcrumbs'][] = ['label' => 'Transaction Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->transaction_type_id, 'url' => ['view', 'transaction_type_id' => $model->transaction_type_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="transaction-types-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
