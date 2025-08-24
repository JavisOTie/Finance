<?php

use yii\helpers\Url;
use yii\helpers\Html;
use kartik\grid\GridView;
use kartik\select2\Select2;
use app\models\AccountTypes;
use kartik\grid\ActionColumn;

/** @var yii\web\View $this */
/** @var app\models\AccountTypesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Account Types';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="account-types-index container py-4">

    <!-- Header with Title + Button -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- <h2 class="fw-bold text-primary mb-0">
            <i class="bi bi-collection"></i> </?= Html::encode($this->title) ?>
        </h2> -->
        <?= Html::a('<i class="bi bi-plus-circle"></i> Create Account Type', 
            ['create'], 
            ['class' => 'btn btn-success rounded-pill shadow-sm px-3 py-2']
        ) ?>
    </div>

    <!-- Card for Grid -->
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'hover' => true,
                'striped' => true,
                'condensed' => true,
                'bordered' => false,
                'responsive' => true,
                'resizableColumns' => false,
                'layout' => "{items}\n<div class='d-flex justify-content-between align-items-center mt-3'>{summary}{pager}</div>",
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'type_name',
                        'filter' => Select2::widget([
                            'model' => $searchModel,
                            'attribute' => 'type_name',
                            'data' => [
                                'Cash' => 'Cash',
                                'Bank Account' => 'Bank Account',
                                'Credit Card' => 'Credit Card',
                                'Savings Account' => 'Savings Account',
                                'Loan Account' => 'Loan Account',
                                'Investment Account' => 'Investment Account',
                                'Mobile Money' => 'Mobile Money',
                                'Prepaid Card' => 'Prepaid Card',
                                'Expense Account' => 'Expense Account',
                                'Income Account' => 'Income Account',
                                'Petty Cash' => 'Petty Cash',
                                'Insurance Account' => 'Insurance Account',
                                'Mortgage Account' => 'Mortgage Account',
                                'Business Account' => 'Business Account',
                                'Other Assets' => 'Other Assets',
                            ],
                            'options' => ['placeholder' => 'Filter by Type...'],
                            'pluginOptions' => ['allowClear' => true],
                        ]),
                        'contentOptions' => ['class' => 'fw-semibold text-dark'],
                    ],

                    [
                        'class' => ActionColumn::class,
                        'template' => '{update}', // only update
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-pencil-square"></i> Update',
                                    $url,
                                    ['class' => 'btn btn-sm btn-primary rounded-pill shadow-sm px-3']
                                );
                            },
                        ],
                        'urlCreator' => function ($action, AccountTypes $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'account_type_id' => $model->account_type_id]);
                        }
                    ],
                ],
                'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
                'pager' => [
                    'options' => ['class' => 'pagination pagination-sm justify-content-center mb-0'],
                    'linkOptions' => ['class' => 'page-link rounded-pill shadow-sm mx-1'],
                    'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link rounded-pill'],
                ],
            ]); ?>
        </div>
    </div>
</div>
