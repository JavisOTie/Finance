<?php

use yii\helpers\Url;
use app\models\Users;
use yii\helpers\Html;
use app\models\Account;
use kartik\grid\GridView;
use app\models\Transactions;
use yii\helpers\ArrayHelper;
use app\models\TransactionTypes;

/** @var yii\web\View $this */
/** @var app\models\TransactionsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Transactions';
$this->params['breadcrumbs'][] = $this->title;

// Map related models
$users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
$accounts = ArrayHelper::map(Account::find()->all(), 'account_id', 'account_name');
$transactionTypes = ArrayHelper::map(TransactionTypes::find()->all(), 'transaction_type_id', 'transaction_type_name');
?>
<div class="transactions-index container mt-4">

    <!-- <h1 class="mb-4"></?= Html::encode($this->title) ?></h1> -->

    <p>
        <?= Html::a('Create Transaction', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'bordered' => true,
        'striped' => true,
        'condensed' => true,
        'hover' => true,
        'responsive' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'account_id',
                'value' => function ($model) use ($accounts) {
                    return $accounts[$model->account_id] ?? 'N/A';
                },
                'filter' => $accounts,
                'label' => 'Account'
            ],
            [
                'attribute' => 'user_id',
                'value' => function ($model) use ($users) {
                    return $users[$model->user_id] ?? 'N/A';
                },
                'filter' => $users,
                'label' => 'User'
            ],
            [
                'attribute' => 'transaction_type_id',
                'value' => function ($model) use ($transactionTypes) {
                    return $transactionTypes[$model->transaction_type_id] ?? 'N/A';
                },
                'filter' => $transactionTypes,
                'label' => 'Transaction Type'
            ],
            [
                'attribute' => 'amount',
                'format' => ['decimal', 2],
            ],
            'description',
            [
                'attribute' => 'created_at',
                'format' => ['datetime'],
                'filter' => false,
            ],

            [
                'class' => 'kartik\grid\ActionColumn',
                'template' => '{update}',
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a(
                            '<i class="bi bi-pencil-square"></i> Update',
                            $url,
                            ['class' => 'btn btn-primary btn-sm']
                        );
                    },
                ],
                'urlCreator' => function ($action, Transactions $model, $key, $index) {
                    return Url::toRoute([$action, 'transaction_id' => $model->transaction_id]);
                }
            ],
        ],
    ]); ?>

</div>
