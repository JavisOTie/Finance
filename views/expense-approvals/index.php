<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use app\models\ExpenseApprovals;

/** @var yii\web\View $this */
/** @var app\models\ExpenseApprovalsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Expense Approvals';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expense-approvals-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Expense Approvals', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'approval_id',
            'expense_id',
            'approval_status_id',
            'approved_by',
            'comments',
            'decision_date',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, ExpenseApprovals $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'approval_id' => $model->approval_id]);
                 }
            ],
        ],
    ]); ?>


</div>
