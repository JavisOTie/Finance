<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ExpenseApprovals $model */

$this->title = 'Create Expense Approvals';
$this->params['breadcrumbs'][] = ['label' => 'Expense Approvals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expense-approvals-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
