<?php

use yii\helpers\Url;
use yii\helpers\Html;
use app\models\Branches;
use app\models\Products;
use kartik\grid\GridView;
use app\models\ProductTypes;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\ProductsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Products';
$this->params['breadcrumbs'][] = $this->title;

// Fetch related data for dropdowns
$branches = Branches::find()->all();
$branchList = ArrayHelper::map($branches, 'branch_id', 'branch_name');

$productTypes = ProductTypes::find()->all();
$productTypeList = ArrayHelper::map($productTypes, 'product_type_id', 'type_name');
?>

<div class="products-index container mt-4">

    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0"><?= Html::encode($this->title) ?></h3>
            <?= Html::a('<i class="bi bi-plus-circle"></i> Create Product', ['create'], ['class' => 'btn btn-light text-primary fw-bold']) ?>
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
                'resizableColumns' => true,
                'pjax' => true,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    // 'product_id',
                    [
                        'attribute' => 'branch_id',
                        'value' => function ($model) use ($branchList) {
                            return $branchList[$model->branch_id] ?? 'Unknown';
                        },
                        'filter' => $branchList,
                        'label' => 'Branch Name'
                    ],
                    [
                        'attribute' => 'product_type_id',
                        'value' => function ($model) use ($productTypeList) {
                            return $productTypeList[$model->product_type_id] ?? 'Unknown';
                        },
                        'filter' => $productTypeList,
                        'label' => 'Product Type'
                    ],
                    'product_name',
                    'interest_rate',
                    'minimum_balance',
                    'created_at',
                    'updated_at',

                    [
                        'class' => 'kartik\grid\ActionColumn',
                        'template' => '{update}', // Only Update button
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a('<i class="bi bi-pencil-square"></i> Update', $url, [
                                    'class' => 'btn btn-sm btn-warning fw-bold',
                                    'title' => 'Update Product'
                                ]);
                            },
                        ],
                        'urlCreator' => function ($action, Products $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'product_id' => $model->product_id]);
                        }
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
