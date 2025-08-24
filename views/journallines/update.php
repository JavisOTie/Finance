<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\JournalLines $model */

$this->title = 'Update Journal Lines: ' . $model->line_id;
$this->params['breadcrumbs'][] = ['label' => 'Journal Lines', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->line_id, 'url' => ['view', 'line_id' => $model->line_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="journal-lines-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
