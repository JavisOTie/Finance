<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BalanceSheets $model */

$this->title = 'Create Balance Sheets';
$this->params['breadcrumbs'][] = ['label' => 'Balance Sheets', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="balance-sheets-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
