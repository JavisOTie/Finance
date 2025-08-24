<?php

use yii\helpers\Url;
use app\models\Loans;
use yii\helpers\Html;
use app\models\Branches;
use app\models\Customers;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\LoansSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Loans';
$this->params['breadcrumbs'][] = $this->title;

$branches  = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
$customers = ArrayHelper::map(Customers::find()->all(), 'customer_id', 'full_name');
?>
<div class="container mt-4 loans-index">

    <div class="row mb-3">
        <div class="col-md-6">
            <h1 class="h3 fw-bold text-primary">
                <i class="bi bi-cash-stack"></i> <?= Html::encode($this->title) ?>
            </h1>
        </div>
        <div class="col-md-6 text-end">
            <?= Html::a('<i class="bi bi-plus-circle"></i> Create Loan', ['create'], [
                'class' => 'btn btn-success shadow-sm rounded-pill px-3'
            ]) ?>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel'  => null, // ✅ removed dropdown filters
                'bordered'     => true,
                'striped'      => true,
                'hover'        => true,
                'condensed'    => true,
                'responsive'   => true,
                'pjax'         => true,
                'panel' => [
                    'heading' => '<i class="bi bi-bank2"></i> Loan Records',
                    'type'    => 'primary',
                    'footer'  => false,
                ],
                'columns' => [
                    ['class' => 'kartik\grid\SerialColumn'],

                    [
                        'attribute' => 'branch_id',
                        'value'     => function ($model) use ($branches) {
                            return $branches[$model->branch_id] ?? 'N/A';
                        },
                        'label'  => 'Branch',
                        'group'  => true,
                    ],
                    [
                        'attribute' => 'customer_id',
                        'value'     => function ($model) use ($customers) {
                            return $customers[$model->customer_id] ?? 'N/A';
                        },
                        'label'  => 'Customer',
                    ],
                    'borrower_name',
                    [
                        'attribute' => 'loan_amount',
                        'hAlign'    => 'right',
                        'label'     => 'Loan Amount',
                    ],
                    [
                        'attribute' => 'interest_rate',
                        'format'    => ['decimal', 2],
                        'hAlign'    => 'center',
                        'label'     => 'Interest Rate (%)',
                    ],
                    [
                        'attribute' => 'start_date',
                        'format'    => ['date', 'php:M d, Y'],
                    ],
                    [
                        'attribute' => 'due_date',
                        'format'    => ['date', 'php:M d, Y'],
                    ],
                    [
                        'attribute' => 'status',
                        'format'    => 'raw',
                        'value'     => function ($model) {
                            $badgeClass = match (strtolower($model->status)) {
                                'active'  => 'success',
                                'pending' => 'warning',
                                'closed'  => 'secondary',
                                default   => 'dark',
                            };
                            return "<span class='badge bg-{$badgeClass}'>" . ucfirst($model->status) . "</span>";
                        },
                    ],
                    [
                        'class'   => 'kartik\grid\ActionColumn',
                        'template'=> '{update}',
                        'header'  => 'Actions',
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a('<i class="bi bi-pencil-square"></i> Update', $url, [
                                    'class' => 'btn btn-sm btn-primary rounded-pill px-3',
                                    'title' => 'Update Loan',
                                ]);
                            },
                        ],
                        'urlCreator' => function ($action, Loans $model, $key, $index) {
                            return Url::toRoute([$action, 'loan_id' => $model->loan_id]);
                        }
                    ],
                ],
                'pager' => [
                    'class' => \yii\bootstrap5\LinkPager::class,
                    'options' => ['class' => 'pagination justify-content-center mt-3'],
                    'linkContainerOptions' => ['class' => 'page-item'],
                    'linkOptions' => ['class' => 'page-link'],
                ],
            ]); ?>
        </div>
    </div>
</div>
