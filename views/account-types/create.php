<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\AccountTypes $model */

$this->title = 'Create Account Types';
$this->params['breadcrumbs'][] = ['label' => 'Account Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="account-types-create">

    <!-- <h1></?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
