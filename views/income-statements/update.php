<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\IncomeStatements $model */

$this->title = 'Update Income Statements: ' . $model->statement_id;
$this->params['breadcrumbs'][] = ['label' => 'Income Statements', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->statement_id, 'url' => ['view', 'statement_id' => $model->statement_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="income-statements-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
