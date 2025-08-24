<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ExpenseApprovals $model */

$this->title = 'Update Expense Approvals: ' . $model->approval_id;
$this->params['breadcrumbs'][] = ['label' => 'Expense Approvals', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->approval_id, 'url' => ['view', 'approval_id' => $model->approval_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="expense-approvals-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
