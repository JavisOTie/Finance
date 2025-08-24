<?php

use yii\helpers\Url;
use app\models\Users;
use yii\helpers\Html;
use app\models\Vendors;
use app\models\Branches;
use kartik\grid\GridView;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use kartik\grid\ActionColumn;
use app\models\PurchaseOrders;

/** @var yii\web\View $this */
/** @var app\models\PurchaseOrdersSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Purchase Orders';
$this->params['breadcrumbs'][] = $this->title;

// ✅ Fetch data for dropdowns
$branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
$vendors  = ArrayHelper::map(Vendors::find()->all(), 'vendor_id', 'vendor_name');
$users    = ArrayHelper::map(Users::find()->all(), 'user_id', 'username'); // adjust fields if needed
?>
<div class="purchase-orders-index container mt-4">

    <p>
        <?= Html::a('Create Purchase Order', ['create'], ['class' => 'btn btn-success btn-lg']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'hover' => true,
        'bordered' => true,
        'striped' => true,
        'condensed' => true,
        'responsive' => true,
        'headerRowOptions' => ['class' => 'table-dark text-center'],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'branch_id',
                'value' => function ($model) use ($branches) {
                    return $branches[$model->branch_id] ?? 'N/A';
                },
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => $branches,
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                    'options' => ['placeholder' => 'Select Branch'],
                ],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'vendor_id',
                'value' => function ($model) use ($vendors) {
                    return $vendors[$model->vendor_id] ?? 'N/A';
                },
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => $vendors,
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                    'options' => ['placeholder' => 'Select Vendor'],
                ],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'order_date',
                'format' => ['date', 'php:Y-m-d'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'status',
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => [
                    'Pending' => 'Pending',
                    'Approved' => 'Approved',
                    'Rejected' => 'Rejected'
                ],
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                    'options' => ['placeholder' => 'Select Status'],
                ],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'total_amount',
                'format' => ['decimal', 2],
                'contentOptions' => ['class' => 'text-end'],
            ],
            [
                'attribute' => 'created_by',
                'value' => function ($model) use ($users) {
                    return $users[$model->created_by] ?? 'Unknown';
                },
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => $users,
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                    'options' => ['placeholder' => 'Select User'],
                ],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'created_at',
                'format' => ['datetime', 'php:Y-m-d H:i'],
                'contentOptions' => ['class' => 'text-center'],
            ],

            [
                'class' => ActionColumn::class,
                'header' => 'Actions',
                'template' => '{update}', // ✅ Only Update button
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('Update', $url, [
                            'class' => 'btn btn-warning btn-sm'
                        ]);
                    },
                ],
                'urlCreator' => function ($action, PurchaseOrders $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'po_id' => $model->po_id]);
                }
            ],
        ],
    ]); ?>
</div>
