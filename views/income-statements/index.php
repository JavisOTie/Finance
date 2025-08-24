<?php

use app\models\IncomeStatements;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\IncomeStatementsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Income Statements';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="income-statements-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Income Statements', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'statement_id',
            'branch_id',
            'period_start',
            'period_end',
            'total_revenue',
            //'total_expense',
            //'net_income',
            //'generated_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, IncomeStatements $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'statement_id' => $model->statement_id]);
                 }
            ],
        ],
    ]); ?>


</div>
