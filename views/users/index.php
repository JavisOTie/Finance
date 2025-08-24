<?php

use yii\helpers\Url;
use app\models\Roles;
use app\models\Users;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\models\Branches;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\grid\ActionColumn;

/** @var yii\web\View $this */
/** @var app\models\UsersSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="users-index container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">
            <i class="fas fa-users"></i> <?= Html::encode($this->title) ?>
        </h1>
    </div>

    <p>
        <?= Html::a('Create Users', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'bordered' => true,
            'striped' => true,
            'condensed' => true,
            'hover' => true,
            'responsive' => true,
            'pjax' => true,
            'summaryOptions' => ['class' => 'text-muted small'],
            'columns' => [
                ['class' => 'kartik\grid\SerialColumn'],

                'username',
                'email:email',

                [
                    'attribute' => 'role_id',
                    'label' => 'Role',
                    'value' => function ($model) {
                        return $model->role ? $model->role->role_name : '(not set)';
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => ArrayHelper::map(Roles::find()->all(), 'role_id', 'role_name'),
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => 'Select Role'],
                ],

                [
                    'attribute' => 'branch_id',
                    'label' => 'Branch',
                    'value' => function ($model) {
                        return $model->branch ? $model->branch->branch_name : '(not set)';
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name'),
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => 'Select Branch'],
                ],

                'status',
                'created_at:datetime',
                'updated_at:datetime',

                [
                    'class' => ActionColumn::class,
                    'template' => '{update}',
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i> Update', $url, [
                                'title' => 'Update User',
                                'class' => 'btn btn-sm btn-primary rounded-pill px-3',
                            ]);
                        },
                    ],
                    'urlCreator' => function ($action, Users $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'user_id' => $model->user_id]);
                    }
                ],
            ],
            'pager' => [
                'class' => 'yii\widgets\LinkPager',
                'options' => ['class' => 'pagination justify-content-center'],
                'linkOptions' => ['class' => 'page-link'],
                'disabledPageCssClass' => 'disabled',
                'prevPageCssClass' => 'page-item',
                'nextPageCssClass' => 'page-item',
                'activePageCssClass' => 'active',
            ],
        ]); ?>
    </div>

    <?php Pjax::end(); ?>
</div>
