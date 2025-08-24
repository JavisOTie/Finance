<?php

use yii\helpers\Url;
use yii\helpers\Html;
use kartik\grid\GridView;
use kartik\grid\ActionColumn;
use app\models\ExpenseCategories;

/** @var yii\web\View $this */
/** @var app\models\ExpenseCategoriesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Expense Categories';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="expense-categories-index container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- <h3 class="text-primary"></?= Html::encode($this->title) ?></h3> -->
        <?= Html::a('<i class="bi bi-plus-lg"></i> Create Expense Category', ['create'], ['class' => 'btn btn-success btn-lg']) ?>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'bootstrap' => true,
        'striped' => true,
        'hover' => true,
        'condensed' => true,
        'responsive' => true,
        'pager' => [
            'class' => 'yii\bootstrap5\LinkPager',
            'firstPageLabel' => 'First',
            'lastPageLabel' => 'Last',
            'nextPageLabel' => 'Next',
            'prevPageLabel' => 'Prev',
            'maxButtonCount' => 5,
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'category_name',

            [
                'class' => ActionColumn::class,
                'template' => '{update}', // only show update
                'buttons' => [
                    'update' => function ($url, $model, $key) {
                        return Html::a(
                            '<i class="bi bi-pencil-square"></i> Update',
                            $url,
                            ['class' => 'btn btn-warning btn-sm me-2 shadow']
                        );
                    },
                ],
                'urlCreator' => function ($action, ExpenseCategories $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'category_id' => $model->category_id]);
                }
            ],
        ],
        'panel' => [
            'type' => 'primary',
            'heading' => '<i class="bi bi-list-ul"></i> Expense Categories List',
            'before' => false,
            'after' => false,
        ],
    ]); ?>

</div>

<style>
.grid-view th {
    text-align: center;
    font-weight: 600;
}
.grid-view td {
    vertical-align: middle;
    text-align: center;
}
.btn-warning i {
    margin-right: 5px;
}
</style>
