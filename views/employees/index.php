<?php

use yii\helpers\Url;
use app\models\Users;
use yii\helpers\Html;
use app\models\Branches;
use app\models\Employees;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\grid\ActionColumn;

/** @var yii\web\View $this */
/** @var app\models\EmployeesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Employees';
$this->params['breadcrumbs'][] = $this->title;

// Prepare arrays for filtering
$branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
$users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
?>

<div class="employees-index container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- <h1 class="h4 mb-0"><i class="fas fa-users"></i> </?= Html::encode($this->title) ?></h1> -->
        <p>
            <?= Html::a('Create Employee', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    </div>

    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'responsive' => true,
            'hover' => true,
            'striped' => true,
            'condensed' => true,
            'pjax' => true,
            'summaryOptions' => ['class' => 'text-muted small'],
            'columns' => [
                ['class' => 'kartik\grid\SerialColumn'],

                [
                    'attribute' => 'user_id',
                    'label' => 'User',
                    'value' => function ($model) {
                        return $model->user ? $model->user->username : '(not set)';
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => $users,
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => 'Select User'],
                ],

                [
                    'attribute' => 'branch_id',
                    'label' => 'Branch',
                    'value' => function ($model) {
                        return $model->branch ? $model->branch->branch_name : '(not set)';
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => $branches,
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => 'Select Branch'],
                ],

                'full_name',
                'position',
                'email:email',
                'phone_number',
                'hire_date:datetime',

                [
                    'class' => ActionColumn::class,
                    'template' => '{update}', // Only update button
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i> Update', $url, [
                                'class' => 'btn btn-sm btn-primary rounded-pill px-3',
                                'title' => 'Update Employee',
                            ]);
                        },
                    ],
                    'urlCreator' => function ($action, Employees $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'employee_id' => $model->employee_id]);
                    },
                    'width' => '120px',
                ],
            ],
            'pager' => [
                'class' => 'yii\widgets\LinkPager',
                'options' => ['class' => 'pagination justify-content-center mt-3'],
                'linkOptions' => ['class' => 'page-link'],
                'disabledPageCssClass' => 'disabled',
                'prevPageCssClass' => 'page-item',
                'nextPageCssClass' => 'page-item',
                'activePageCssClass' => 'active',
            ],
        ]); ?>
    </div>
</div>
