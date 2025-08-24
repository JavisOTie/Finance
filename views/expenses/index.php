<?php

use yii\helpers\Url;
use app\models\Users;
use yii\helpers\Html;
use app\models\Branches;
use app\models\Expenses;
use app\models\Products;
use kartik\grid\GridView;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\models\ExpenseCategories;
use kartik\bs5dropdown\ButtonDropdown;

/** @var yii\web\View $this */
/** @var app\models\ExpensesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Expenses';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expenses-index">
<!-- 
    <h1></?= Html::encode($this->title) ?></h1> -->

    <p>
        <?= Html::a('Create Expense', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'hover' => true,
        'bordered' => true,
        'striped' => true,
        'condensed' => true,
        'responsive' => true,
        'pjax' => true,
        'layout' => "{items}\n{pager}",
        'pager' => [
            'class' => 'yii\bootstrap5\LinkPager',
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            // 'expense_id',
            [
                'attribute' => 'branch_id',
                'value' => 'branch.branch_name',
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name'),
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                ],
                'filterInputOptions' => ['placeholder' => 'Select Branch'],
                'format' => 'raw'
            ],
            [
                'attribute' => 'category_id',
                'value' => 'category.category_name',
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => ArrayHelper::map(ExpenseCategories::find()->all(), 'category_id', 'category_name'),
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                ],
                'filterInputOptions' => ['placeholder' => 'Select Category'],
                'format' => 'raw'
            ],
            [
                'attribute' => 'product_id',
                'value' => 'product.product_name',
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => ArrayHelper::map(Products::find()->all(), 'product_id', 'product_name'),
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                ],
                'filterInputOptions' => ['placeholder' => 'Select Product'],
                'format' => 'raw'
            ],
            'amount',
            'expense_date',
            'description:ntext',
            [
                'attribute' => 'created_by',
                'value' => 'createdBy.username',
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => ArrayHelper::map(Users::find()->all(), 'user_id ', 'username'),
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                ],
                'filterInputOptions' => ['placeholder' => 'Select User'],
                'format' => 'raw'
            ],
            'created_at',
            [
                'class' => 'kartik\grid\ActionColumn',
                'template' => '{update}',
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('<i class="bi bi-pencil-square"></i> Update', $url, [
                            'class' => 'btn btn-primary btn-sm',
                            'title' => 'Update Expense',
                        ]);
                    },
                ],
                'urlCreator' => function ($action, Expenses $model, $key, $index) {
                    return Url::toRoute([$action, 'expense_id' => $model->expense_id]);
                }
            ],
        ],
    ]); ?>

</div>
