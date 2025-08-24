<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductTypes $model */

$this->title = 'Update Product Types: ' . $model->product_type_id;
$this->params['breadcrumbs'][] = ['label' => 'Product Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->product_type_id, 'url' => ['view', 'product_type_id' => $model->product_type_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="product-types-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
