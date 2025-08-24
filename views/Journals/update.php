<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Journals $model */

$this->title = 'Update Journals: ' . $model->journal_id;
$this->params['breadcrumbs'][] = ['label' => 'Journals', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->journal_id, 'url' => ['view', 'journal_id' => $model->journal_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="journals-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
