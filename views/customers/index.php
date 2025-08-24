<?php

use yii\helpers\Url;
use yii\helpers\Html;
use app\models\Branches;
use app\models\Customers;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\grid\ActionColumn;

/** @var yii\web\View $this */
/** @var app\models\CustomersSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $branchList */

$this->title = 'Customers';
$this->params['breadcrumbs'][] = $this->title;

// Fetch branch list for filter
$branchList = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

?>

<div class="customers-index container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- <h1 class="h4 mb-0"><i class="fas fa-users"></i> </?= Html::encode($this->title) ?></h1> -->
        <p>
            <?= Html::a('<i class="fas fa-plus"></i> Create Customer', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    </div>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'pjax' => true,
            'responsive' => true,
            'hover' => true,
            'striped' => true,
            'bordered' => true,
            'condensed' => true,
            'summaryOptions' => ['class' => 'text-muted small'],
            'columns' => [
                ['class' => 'kartik\grid\SerialColumn'],

                [
                    'attribute' => 'branch_id',
                    'label' => 'Branch',
                    'value' => function($model) {
                        return $model->branch ? $model->branch->branch_name : '(not set)';
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => $branchList,
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => 'Select Branch'],
                ],

                'full_name',
                'dob:date',
                'email:email',
                'phone_number',
                'address',
                'created_at:datetime',

                [
                    'class' => ActionColumn::class,
                    'template' => '{update}', // Only update button
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i> Update', $url, [
                                'class' => 'btn btn-sm btn-primary rounded-pill px-3',
                                'title' => 'Update Customer',
                            ]);
                        },
                    ],
                    'urlCreator' => function ($action, Customers $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'customer_id' => $model->customer_id]);
                    }
                ],
            ],
            'pager' => [
                'class' => \yii\widgets\LinkPager::class,
                'options' => ['class' => 'pagination justify-content-center mt-3'],
                'linkOptions' => ['class' => 'page-link'],
                'disabledPageCssClass' => 'disabled',
                'prevPageCssClass' => 'page-item',
                'nextPageCssClass' => 'page-item',
                'activePageCssClass' => 'active',
            ],
        ]); ?>
    </div>

</div>
