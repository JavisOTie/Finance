<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ExpenseReceipts $model */

$this->title = 'Create Expense Receipts';
$this->params['breadcrumbs'][] = ['label' => 'Expense Receipts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expense-receipts-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
