<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\TransactionTypes $model */

$this->title = 'Create Transaction Types';
$this->params['breadcrumbs'][] = ['label' => 'Transaction Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transaction-types-create">
<!-- 
    <h1></?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
