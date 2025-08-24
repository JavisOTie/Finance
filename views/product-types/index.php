<?php

use yii\helpers\Url;
use yii\helpers\Html;
use kartik\grid\GridView;   // ✅ Using Kartik GridView
use app\models\ProductTypes;

/** @var yii\web\View $this */
/** @var app\models\ProductTypesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Product Types';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-types-index container mt-4">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0"><?= Html::encode($this->title) ?></h3>
            <?= Html::a('<i class="bi bi-plus-circle"></i> Create Product Type', ['create'], ['class' => 'btn btn-light']) ?>
        </div>

        <div class="card-body">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'bordered' => true,
                'striped' => true,
                'condensed' => true,
                'hover' => true,
                'responsive' => true,
                'responsiveWrap' => false,
                'columns' => [
                    ['class' => 'kartik\grid\SerialColumn'],

                    [
                        'attribute' => 'type_name',
                        'vAlign' => 'middle',
                        'hAlign' => 'left',
                    ],
                    [
                        'class' => 'kartik\grid\ActionColumn',
                        'template' => '{update}',  // ✅ Only show Update
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-pencil-square"></i> Update',
                                    $url,
                                    ['class' => 'btn btn-sm btn-warning']
                                );
                            },
                        ],
                        'urlCreator' => function ($action, ProductTypes $model, $key, $index) {
                            return Url::toRoute([$action, 'product_type_id' => $model->product_type_id]);
                        },
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
