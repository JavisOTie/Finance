<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ReportTypes $model */

$this->title = 'Update Report Types: ' . $model->report_type_id;
$this->params['breadcrumbs'][] = ['label' => 'Report Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->report_type_id, 'url' => ['view', 'report_type_id' => $model->report_type_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="report-types-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
