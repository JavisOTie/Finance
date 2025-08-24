<?php

use app\models\ExpenseReceipts;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ExpenseReceiptsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Expense Receipts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expense-receipts-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Expense Receipts', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'receipt_id',
            'expense_id',
            'file_path',
            'uploaded_by',
            'uploaded_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, ExpenseReceipts $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'receipt_id' => $model->receipt_id]);
                 }
            ],
        ],
    ]); ?>


</div>
