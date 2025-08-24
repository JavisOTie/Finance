<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\IncomeStatement $model */

$this->title = 'Create Income Statement';
$this->params['breadcrumbs'][] = ['label' => 'Income Statements', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="income-statement-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
