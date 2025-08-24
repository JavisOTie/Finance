<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Budgets;
use yii\grid\ActionColumn;

/** @var yii\web\View $this */
/** @var app\models\BudgetsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Budgets';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="budgets-index">

    <p>
        <?= Html::a('Create Budgets', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'branch_id',
                'value' => function ($model) {
                    return $model->branch ? $model->branch->branch_name : 'N/A';
                },
                'label' => 'Branch Name',
            ],
            [
                'attribute' => 'category_id',
                'value' => function ($model) {
                    return $model->category ? $model->category->category_name : 'N/A';
                },
                'label' => 'Category Name',
            ],
            'period_year',
            'period_month',
            'amount',
            'created_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Budgets $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'budget_id' => $model->budget_id]);
                 }
            ],
        ],
    ]); ?>

</div>
