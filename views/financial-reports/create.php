<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FinancialReports $model */

$this->title = 'Create Financial Reports';
$this->params['breadcrumbs'][] = ['label' => 'Financial Reports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="financial-reports-create">

    <!-- <h1></?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
