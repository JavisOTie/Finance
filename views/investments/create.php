<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Investments $model */

$this->title = 'Create Investments';
$this->params['breadcrumbs'][] = ['label' => 'Investments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="investments-create">

    <!-- <h1></?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
