<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CashFlow $model */

$this->title = 'Update Cash Flow: ' . $model->cashflow_id;
$this->params['breadcrumbs'][] = ['label' => 'Cash Flows', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->cashflow_id, 'url' => ['view', 'cashflow_id' => $model->cashflow_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="cash-flow-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
