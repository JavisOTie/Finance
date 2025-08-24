<?php

use yii\helpers\Url;
use app\models\Users;
use yii\helpers\Html;
use app\models\Branches;
use kartik\grid\GridView;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\models\FinancialReports;

/** @var yii\web\View $this */
/** @var app\models\FinancialReportsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Financial Reports';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="financial-reports-index container mt-4">

    <div class="card shadow-lg rounded-3 border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><?= Html::encode($this->title) ?></h4>
            <?= Html::a('<i class="bi bi-plus-circle"></i> Create Financial Report', 
                ['create'], 
                ['class' => 'btn btn-light btn-sm shadow']) ?>
        </div>

        <div class="card-body">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel'  => $searchModel,
                'responsive'   => true,
                'hover'        => true,
                'condensed'    => false,
                'floatHeader'  => true,
                'panel' => [
                    'type' => 'primary',
                    'heading' => '<i class="bi bi-file-earmark-text"></i> Financial Reports Listing',
                ],
                'toolbar' => [
                    '{export}',
                    '{toggleData}'
                ],
                'columns' => [
                    ['class' => 'kartik\grid\SerialColumn'],

                    // 'report_id',
                    [
                        'attribute' => 'branch_id',
                        'filterType' => GridView::FILTER_SELECT2,
                        'filter' => ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name'),
                        'filterWidgetOptions' => [
                            'pluginOptions' => ['allowClear' => true],
                        ],
                        'filterInputOptions' => ['placeholder' => 'Select Branch'],
                        'value' => function ($model) {
                            return $model->branch->branch_name ?? 'N/A';
                        }
                    ],
                    [
                        'attribute' => 'report_type',
                        'filterType' => GridView::FILTER_SELECT2,
                        'filter' => [
                            'Balance Sheet' => 'Balance Sheet',
                            'Income Statement' => 'Income Statement',
                            'Cash Flow' => 'Cash Flow',
                        ],
                        'filterWidgetOptions' => [
                            'pluginOptions' => ['allowClear' => true],
                        ],
                        'filterInputOptions' => ['placeholder' => 'Select Report Type'],
                    ],
                    'period_start:date',
                    'period_end:date',
                    [
                        'attribute' => 'created_by',
                        'filterType' => GridView::FILTER_SELECT2,
                        'filter' => ArrayHelper::map(Users::find()->all(), 'id', 'username'),
                        'filterWidgetOptions' => [
                            'pluginOptions' => ['allowClear' => true],
                        ],
                        'filterInputOptions' => ['placeholder' => 'Select User'],
                        'value' => function ($model) {
                            return $model->createdBy->username ?? 'N/A';
                        }
                    ],
                    'created_at:datetime',

                    [
                        'class' => 'kartik\grid\ActionColumn',
                        'template' => '{update} ',
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-pencil-square"></i> Update',
                                    $url,
                                    ['class' => 'btn btn-sm btn-outline-primary me-1']
                                );
                            },
                            // 'delete' => function ($url, $model) {
                            //     return Html::a(
                            //         '<i class="bi bi-trash"></i>',
                            //         $url,
                            //         [
                            //             'class' => 'btn btn-sm btn-outline-danger',
                            //             'data-confirm' => 'Are you sure you want to delete this item?',
                            //             'data-method' => 'post',
                            //         ]
                            //     );
                            // },
                        ],
                        'urlCreator' => function ($action, FinancialReports $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'report_id' => $model->report_id]);
                        }
                    ],
                ],
                'pager' => [
                    'class' => 'yii\bootstrap5\LinkPager',
                ],
            ]); ?>
        </div>
    </div>
</div>
