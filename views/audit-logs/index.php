<?php

use yii\helpers\Url;
use app\models\Users;
use yii\helpers\Html;
use app\models\Branches;
use yii\widgets\LinkPager;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\AuditLogsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Audit Logs';
$this->params['breadcrumbs'][] = $this->title;

$gradientClasses = [
    'bg-gradient-primary',
    'bg-gradient-success',
    'bg-gradient-warning',
    'bg-gradient-info',
    'bg-gradient-danger',
    'bg-gradient-secondary'
];
?>
<div class="audit-logs-index container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <!-- <h2 class="fw-bold text-primary"></?= Html::encode($this->title) ?></h2> -->
        <?= Html::a('<i class="bi bi-plus-circle"></i> Create Audit Log', ['create'], ['class' => 'btn btn-success shadow-sm']) ?>
    </div>

    <!-- Search/Filter Form -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'method' => 'get',
                'action' => ['index'],
            ]); ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <?= $form->field($searchModel, 'branch_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name'),
                        'options' => ['placeholder' => 'Select Branch...'],
                        'pluginOptions' => ['allowClear' => true],
                    ])->label(false) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($searchModel, 'user_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(Users::find()->all(), 'user_id', 'username'),
                        'options' => ['placeholder' => 'Select User...'],
                        'pluginOptions' => ['allowClear' => true],
                    ])->label(false) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($searchModel, 'created_at')->widget(DatePicker::class, [
                        'options' => ['placeholder' => 'Select date...'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayHighlight' => true,
                        ]
                    ])->label(false) ?>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-3">
                <?= Html::submitButton('Filter', ['class' => 'btn btn-primary me-2']) ?>
                <?= Html::a('Reset', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <!-- Cards for each Audit Log -->
    <div class="row g-4">
        <?php foreach ($dataProvider->getModels() as $index => $model): ?>
            <?php 
                $gradient = $gradientClasses[$index % count($gradientClasses)];
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card text-white shadow-lg border-0 <?= $gradient ?>">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-person-check"></i> 
                            <?= $model->user ? Html::encode($model->user->username) : 'Unknown User' ?>
                        </h5>
                        <p class="card-text mb-1"><strong>Branch:</strong> <?= $model->branch ? Html::encode($model->branch->branch_name) : 'N/A' ?></p>
                        <p class="card-text mb-1"><strong>Action:</strong> <?= Html::encode($model->action) ?></p>
                        <p class="card-text mb-1"><strong>IP:</strong> <?= Html::encode($model->ip_address) ?></p>
                        <p class="card-text"><strong>Created At:</strong> <?= Yii::$app->formatter->asDatetime($model->created_at, 'php:Y-m-d H:i:s') ?></p>
                        <div class="d-flex justify-content-end">
                            <?= Html::a('<i class="bi bi-pencil-square"></i> Update', 
                                Url::to(['update', 'log_id' => $model->log_id]), 
                                ['class' => 'btn btn-light btn-sm fw-bold shadow-sm']
                            ) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        <?= LinkPager::widget([
            'pagination' => $dataProvider->pagination,
            'options' => ['class' => 'pagination justify-content-center'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledListItemSubTagOptions' => ['class' => 'page-link disabled'],
        ]) ?>
    </div>
</div>
