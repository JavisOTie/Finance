<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BalanceSheets $model */

$this->title = 'Update Balance Sheets: ' . $model->sheet_id;
$this->params['breadcrumbs'][] = ['label' => 'Balance Sheets', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->sheet_id, 'url' => ['view', 'sheet_id' => $model->sheet_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="balance-sheets-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
