<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ReportTypes $model */

$this->title = 'Create Report Types';
$this->params['breadcrumbs'][] = ['label' => 'Report Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-types-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
