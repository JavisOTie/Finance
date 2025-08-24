<?php

use app\models\TxnTypes;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\TxnTypesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Txn Types';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="txn-types-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Txn Types', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'txn_type_id',
            'type_name',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, TxnTypes $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'txn_type_id' => $model->txn_type_id]);
                 }
            ],
        ],
    ]); ?>


</div>
