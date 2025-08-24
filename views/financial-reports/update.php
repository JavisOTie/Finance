<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FinancialReports $model */

$this->title = 'Update Financial Reports: ' . $model->report_id;
$this->params['breadcrumbs'][] = ['label' => 'Financial Reports', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->report_id, 'url' => ['view', 'report_id' => $model->report_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="financial-reports-update">

    <!-- <h1></?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
