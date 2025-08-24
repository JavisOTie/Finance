<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\TxnTypes $model */

$this->title = 'Create Txn Types';
$this->params['breadcrumbs'][] = ['label' => 'Txn Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="txn-types-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
