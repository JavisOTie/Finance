<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Investments $model */

$this->title = 'Update Investments: ' . $model->investment_id;
$this->params['breadcrumbs'][] = ['label' => 'Investments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->investment_id, 'url' => ['view', 'investment_id' => $model->investment_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="investments-update">

    <!-- <h1></?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
