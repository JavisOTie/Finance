<?php

use yii\helpers\Url;
use yii\helpers\Html;
use kartik\grid\GridView;
use kartik\grid\ActionColumn;
use app\models\ApprovalStatuses;

/** @var yii\web\View $this */
/** @var app\models\ApprovalStatusesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Approval Statuses';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="approval-statuses-index">

    <p>
        <?= Html::a('Create Approval Statuses', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'status_name',
            [
                'class' => ActionColumn::class,
                'template' => '{update}', // Only show update button
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a(
                            '<i class="fas fa-edit"></i> Update',
                            $url,
                            ['class' => 'btn btn-sm btn-primary']
                        );
                    },
                ],
                'urlCreator' => function ($action, ApprovalStatuses $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'approval_status_id' => $model->approval_status_id]);
                }
            ],
        ],
        'pager' => [
            'class' => 'yii\bootstrap5\LinkPager', // Bootstrap 5 pagination
            'options' => ['class' => 'pagination justify-content-center'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
        ],
        'tableOptions' => ['class' => 'table table-bordered table-striped table-hover'],
        'bordered' => true,
        'striped' => true,
        'condensed' => true,
        'responsive' => true,
        'hover' => true,
    ]); ?>

</div>
