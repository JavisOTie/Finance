<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ExpenseReceipts $model */

$this->title = 'Update Expense Receipts: ' . $model->receipt_id;
$this->params['breadcrumbs'][] = ['label' => 'Expense Receipts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->receipt_id, 'url' => ['view', 'receipt_id' => $model->receipt_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="expense-receipts-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
