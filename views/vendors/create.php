<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Vendors $model */

$this->title = 'Create Vendors';
$this->params['breadcrumbs'][] = ['label' => 'Vendors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="vendors-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
