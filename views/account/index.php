<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\models\Account;
use app\models\Branches;
use yii\widgets\ActiveForm;
use app\models\AccountTypes;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;

/** @var yii\web\View $this */
/** @var app\models\AccountSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Accounts';
$this->params['breadcrumbs'][] = $this->title;

// Fetch branch and account type mapping
$branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
$accountTypes = ArrayHelper::map(AccountTypes::find()->all(), 'account_type_id', 'type_name');
?>
<div class="account-index container mt-4">

    <!-- <h1 class="mb-4"></?= Html::encode($this->title) ?></h1> -->

    <p>
        <?= Html::a('Create Account', ['create'], ['class' => 'btn btn-success']) ?>
        <?= Html::a('Refresh', ['index'], ['class' => 'btn btn-secondary ms-2']) ?>
    </p>

    <?php Pjax::begin(['id' => 'accounts-pjax']); ?>

    <!-- Search Form -->
    <div class="mb-4">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
            'options' => ['data-pjax' => 1, 'class' => 'row g-3'],
        ]); ?>
            <div class="col-md-4">
                <?= Html::textInput('AccountSearch[account_name]', $searchModel->account_name ?? '', ['class' => 'form-control', 'placeholder' => 'Search Account Name']) ?>
            </div>
            <div class="col-md-4">
                <?= Html::dropDownList('AccountSearch[branch_id]', $searchModel->branch_id ?? '', $branches, ['class' => 'form-control', 'prompt' => 'Filter by Branch']) ?>
            </div>
            <div class="col-md-4">
                <?= Html::dropDownList('AccountSearch[account_type_id]', $searchModel->account_type_id ?? '', $accountTypes, ['class' => 'form-control', 'prompt' => 'Filter by Account Type']) ?>
            </div>
            <div class="col-md-12">
                <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
            </div>
        <?php ActiveForm::end(); ?>
    </div>

    <!-- Cards -->
    <div class="row g-4">
        <?php foreach ($dataProvider->getModels() as $model): ?>
            <?php
                $branchName = $branches[$model->branch_id] ?? 'N/A';
                $accountType = $accountTypes[$model->account_type_id] ?? 'N/A';
                $viewUrl = Url::to(['view', 'account_id' => $model->account_id]);
                $updateUrl = Url::to(['update', 'account_id' => $model->account_id]);
                $deleteUrl = Url::to(['delete', 'account_id' => $model->account_id]);
            ?>
            <div class="col-md-4">
                <div class="card text-white shadow" style="cursor:pointer;" onclick="location.href='<?= $viewUrl ?>'">
                    <!-- Card Image -->
                    <img src="https://img.freepik.com/premium-photo/3d-rendering-safe-full-hundred-dollar-notes_190619-1046.jpg?w=1480" 
                         class="card-img-top" alt="<?= Html::encode($model->account_name) ?>" style="height: 200px; object-fit: cover;">
                    
                    <!-- Card Overlay -->
                    <div class="card-body bg-dark bg-opacity-50">
                        <h5 class="card-title"><?= Html::encode($model->account_name) ?></h5>
                        <p class="card-text mb-1">
                            <strong>Branch:</strong> <?= Html::encode($branchName) ?><br>
                            <strong>Type:</strong> <?= Html::encode($accountType) ?><br>
                            <strong>Balance:</strong> Ksh<?= number_format($model->balance, 2) ?><br>
                            <strong>Created At:</strong> <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
                        </p>
                        <div class="d-flex justify-content-between mt-3">
                            <?= Html::a('Update', $updateUrl, ['class' => 'btn btn-sm btn-primary', 'data-pjax' => '0']) ?>
                            <?= Html::a('Delete', $deleteUrl, [
                                'class' => 'btn btn-sm btn-danger',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this account?',
                                    'method' => 'post',
                                    'pjax' => '0',
                                ],
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        <?= \yii\widgets\LinkPager::widget([
            'pagination' => $dataProvider->pagination,
            'options' => ['class' => 'pagination justify-content-center'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
        ]) ?>
    </div>

    <?php Pjax::end(); ?>

</div>
