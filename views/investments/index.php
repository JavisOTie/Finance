<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Branches;
use app\models\Investments;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\InvestmentsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Investments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="investments-index container mt-4">

    <p>
        <?= Html::a('➕ Create Investment', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel'  => $searchModel,
        'tableOptions' => ['class' => 'table table-bordered table-hover table-striped shadow-sm'],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // ✅ Replace branch_id with branch name using ArrayHelper + Select2 filter
            [
                'attribute' => 'branch_id',
                'value' => function ($model) {
                    return $model->branch ? $model->branch->branch_name : '(Not Set)';
                },
                'filter' => Select2::widget([
                    'model' => $searchModel,
                    'attribute' => 'branch_id',
                    'data' => ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name'),
                    'options' => ['placeholder' => 'Select Branch...'],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'width' => '100%'
                    ],
                ]),
                'format' => 'raw',
            ],

            'investment_type',
            'amount',
            'start_date',
            'maturity_date',
            'status',
            'created_at',

            // ✅ Only Update button (Bootstrap 5 styled)
            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Actions',
                'template' => '{update}',
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('Update', $url, [
                            'class' => 'btn btn-sm btn-warning'
                        ]);
                    },
                ],
                'urlCreator' => function ($action, Investments $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'investment_id' => $model->investment_id]);
                }
            ],
        ],
    ]); ?>

</div>
