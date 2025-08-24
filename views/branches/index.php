<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\Pjax;
use kartik\buttons\Button;
use yii\widgets\LinkPager;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BranchesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Branches';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="branches-index container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a('Create Branch', ['create'], ['class' => 'btn btn-success btn-lg']) ?>
    </div>

    <!-- Search Form -->
    <div class="card shadow-sm p-3 mb-4 bg-light">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>
        <div class="row g-2">
            <div class="col-md-4">
                <?= $form->field($searchModel, 'branch_name')->textInput(['placeholder' => 'Search by Branch Name'])->label(false) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($searchModel, 'location')->textInput(['placeholder' => 'Search by Location'])->label(false) ?>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <?= Html::submitButton('Search', ['class' => 'btn btn-primary me-2']) ?>
                <?= Html::a('Reset', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>

    <?php Pjax::begin(); ?>

    <div class="row">
        <?php foreach ($dataProvider->getModels() as $model): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100 border-0 clickable-card" 
                     data-url="<?= Url::to(['view', 'branch_id' => $model->branch_id]) ?>" 
                     style="cursor: pointer;">
                     
                    <img src="https://bsmedia.business-standard.com/_media/bs/img/article/2023-03/27/full/1679923530-8258.jpg" 
                         class="card-img-top" alt="Branch Image" style="height:200px; object-fit:cover;">
                         
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><?= Html::encode($model->branch_name) ?></h5>
                        <p class="card-text mb-1"><strong>Code:</strong> <?= Html::encode($model->branch_code) ?></p>
                        <p class="card-text mb-1"><strong>Location:</strong> <?= Html::encode($model->location) ?></p>
                        <p class="card-text text-muted"><small>Created: <?= Html::encode($model->created_at) ?></small></p>
                        <p class="card-text text-muted"><small>Updated: <?= Html::encode($model->updated_at) ?></small></p>
                    </div>
                    
                    <div class="card-footer bg-white border-0 d-flex justify-content-between no-click">
                        <?= Html::a('<i class="bi bi-pencil-square"></i> Update', 
                            ['update', 'branch_id' => $model->branch_id], 
                            ['class' => 'btn btn-warning btn-sm']
                        ) ?>
                        <?= Html::a('<i class="bi bi-trash"></i> Delete', 
                            ['delete', 'branch_id' => $model->branch_id], 
                            [
                                'class' => 'btn btn-danger btn-sm',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this branch?',
                                    'method' => 'post',
                                ],
                            ]
                        ) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        <?= LinkPager::widget([
            'pagination' => $dataProvider->pagination,
            'options' => ['class' => 'pagination pagination-lg shadow-sm'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link rounded-pill border-0 mx-1 shadow-sm'],
            'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link rounded-pill text-muted border-0 mx-1'],
            'prevPageLabel' => '<i class="bi bi-chevron-left"></i>',
            'nextPageLabel' => '<i class="bi bi-chevron-right"></i>',
            'firstPageLabel' => '<i class="bi bi-skip-backward-fill"></i>',
            'lastPageLabel' => '<i class="bi bi-skip-forward-fill"></i>',
        ]) ?>
    </div>

    <?php Pjax::end(); ?>

</div>

<?php
// JS to make the whole card clickable except footer buttons
$script = <<<JS
    document.querySelectorAll('.clickable-card').forEach(function(card) {
        card.addEventListener('click', function(e) {
            if (!e.target.closest('.no-click')) { // prevent footer buttons from triggering
                window.location.href = card.dataset.url;
            }
        });
    });
JS;
$this->registerJs($script);
?>
