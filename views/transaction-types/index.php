<?php

use yii\helpers\Url;
use yii\helpers\Html;
use kartik\grid\GridView;
use kartik\grid\ActionColumn;
use app\models\TransactionTypes;

/** @var yii\web\View $this */
/** @var app\models\TransactionTypesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Transaction Types';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transaction-types-index container py-4">
<!-- 
    <h1 class="mb-4"></?= Html::encode($this->title) ?></h1> -->

    <p>
        <?= Html::a('<i class="bi bi-plus-lg"></i> Create Transaction Type', ['create'], ['class' => 'btn btn-success mb-3']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'bootstrap' => true, // Kartik GridView allows this
        'striped' => true,
        'hover' => true,
        'bordered' => true,
        'condensed' => false,
        'responsive' => true,
        'tableOptions' => ['class' => 'table align-middle'],
        'layout' => "{items}\n<div class='d-flex justify-content-center mt-3'>{pager}</div>",
        'pager' => [
            'options' => ['class' => 'pagination pagination-rounded'], // Bootstrap 5 rounded style
            'linkOptions' => ['class' => 'page-link'], // Add Bootstrap 5 page-link class
            'prevPageLabel' => '&laquo;',
            'nextPageLabel' => '&raquo;',
            'firstPageLabel' => 'First',
            'lastPageLabel' => 'Last',
            'maxButtonCount' => 5, // Max number of page buttons to show
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            'transaction_type_name',

            [
                'class' => ActionColumn::class,
                'template' => '{update}', // Only update button
                'buttons' => [
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="bi bi-pencil-square"></i> Update', $url, [
                            'class' => 'btn btn-primary btn-sm'
                        ]);
                    }
                ],
                'urlCreator' => function ($action, TransactionTypes $model, $key, $index) {
                    return Url::toRoute([$action, 'transaction_type_id' => $model->transaction_type_id]);
                }
            ],
        ],
    ]); ?>

</div>
