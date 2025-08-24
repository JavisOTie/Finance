<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\AccountTypes $model */

$this->title = 'Update Account Types: ' . $model->account_type_id;
$this->params['breadcrumbs'][] = ['label' => 'Account Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->account_type_id, 'url' => ['view', 'account_type_id' => $model->account_type_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="account-types-update">

    <!-- <h1></?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
