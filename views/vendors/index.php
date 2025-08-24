<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Vendors;
use app\models\Branches;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\VendorsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

$this->title = 'Vendors';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="vendors-index container py-4">

    <!-- <h1 class="mb-4"></?= Html::encode($this->title) ?></h1> -->

    <p>
        <?= Html::a('<i class="bi bi-plus-lg"></i> Create Vendors', ['create'], ['class' => 'btn btn-success mb-3']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => ['class' => 'table table-hover table-striped table-bordered align-middle'],
        'layout' => "{items}\n{pager}",
        'pager' => [
            'options' => ['class' => 'pagination justify-content-center'],
            'prevPageLabel' => '&laquo;',
            'nextPageLabel' => '&raquo;',
            'firstPageLabel' => 'First',
            'lastPageLabel' => 'Last',
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'branch_id',
                'value' => function ($model) use ($branches) {
                    return $branches[$model->branch_id] ?? 'Not Set';
                },
                'filter' => $branches,
                'label' => 'Branch Name',
            ],
            'vendor_name',
            'contact_info',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update}', // Only update button
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('<i class="bi bi-pencil-square"></i> Update', $url, [
                            'class' => 'btn btn-primary btn-sm'
                        ]);
                    }
                ],
                'urlCreator' => function ($action, $model) {
                    return Url::to([$action, 'vendor_id' => $model->vendor_id]);
                }
            ],
        ],
    ]); ?>

</div>
