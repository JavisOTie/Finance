<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\widgets\LinkPager;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\BalanceSheetsSearch $searchModel */

$this->title = 'Balance Sheets';
$this->params['breadcrumbs'][] = $this->title;

// Safe formatter helper for Kenyan Shillings
function formatCurrency($value) {
    return 'Ksh ' . number_format((float)$value, 2);
}
?>

<div class="balance-sheets-index">

    <h1 class="text-center"><?= Html::encode($this->title) ?></h1>

    <p class="text-right">
        <?= Html::a('➕ Create Balance Sheet', ['create'], ['class' => 'btn btn-success btn-lg']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <div class="row">
        <?php foreach ($dataProvider->getModels() as $model): ?>
            <?php $viewUrl = Url::to(['view', 'sheet_id' => $model->sheet_id]); ?>
            
            <div class="col-md-6">
                <div class="balance-card" onclick="window.location.href='<?= $viewUrl ?>'">

                    <!-- Card Header -->
                    <div class="balance-header text-center">
                        Balance Sheet - <?= $model->branch ? $model->branch->branch_name : '(Not Set)' ?>  
                        <small>(<?= Yii::$app->formatter->asDate($model->report_date) ?>)</small>
                    </div>

                    <!-- Card Body -->
                    <div class="balance-body row text-center">
                        <div class="col-xs-6 asset-box">
                            <h4 class="balance-title mb-3">Assets</h4>
                            <p class="label-text">Total Assets</p>
                            <p class="amount"><strong><?= formatCurrency($model->total_assets) ?></strong></p>
                        </div>
                        <div class="col-xs-6 liability-box">
                            <h4 class="balance-title mb-3">Liabilities</h4>
                            <p class="label-text">Total Liabilities</p>
                            <p class="amount"><strong><?= formatCurrency($model->total_liabilities) ?></strong></p>
                        </div>
                    </div>

                    <div class="balance-body row">
                        <div class="col-xs-12 text-center">
                            <h4 class="balance-title mb-3">Equity</h4>
                            <p class="label-text">Total Equity</p>
                            <p class="amount"><strong><?= formatCurrency($model->total_equity) ?></strong></p>
                        </div>
                    </div>

                    <hr>
                    <!-- Action Buttons -->
                    <div class="row action-buttons">
                        <div class="col-xs-6 pr-1">
                            <?= Html::a('✏️ Update', ['update', 'sheet_id' => $model->sheet_id], [
                                'class' => 'btn btn-warning btn-block'
                            ]) ?>
                        </div>
                        <div class="col-xs-6 pl-1">
                            <?= Html::a('🗑 Delete', ['delete', 'sheet_id' => $model->sheet_id], [
                                'class' => 'btn btn-danger btn-block',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this balance sheet?',
                                    'method' => 'post',
                                ],
                            ]) ?>
                        </div>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="text-center custom-pagination mt-4">
        <?= LinkPager::widget([
            'pagination' => $dataProvider->pagination,
            'options' => ['class' => 'pagination justify-content-center pagination-lg'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledListItemSubTagOptions' => ['class' => 'page-link'],
        ]) ?>
    </div>

    <?php Pjax::end(); ?>
</div>

<!-- Custom Styles -->
<style>
.balance-card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    margin-bottom: 20px;
    padding: 0;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: transform 0.2s ease-in-out;
}
.balance-card:hover {
    transform: scale(1.02);
}
.balance-header {
    background: #007bff;
    color: white;
    padding: 15px;
    font-size: 18px;
    font-weight: bold;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}
.balance-body {
    padding: 20px 15px;
}
.balance-title {
    font-weight: bold;
    border-bottom: 2px solid #007bff;
    display: inline-block;
    margin-bottom: 15px;
}
.label-text {
    font-size: 14px;
    color: #666;
    margin-top: 5px;
}
.amount {
    font-size: 18px;
    color: #333;
    margin-top: 8px;
}

/* add spacing between assets and liabilities */
.asset-box, .liability-box {
    padding-left: 25px;
    padding-right: 25px;
    border-right: 1px solid #eee;
}
.liability-box {
    border-right: none;
}

/* keep buttons neatly inside */
.action-buttons {
    padding: 15px;
}

/* Pagination Styling */
.custom-pagination .pagination {
    margin: 0;
}
.custom-pagination .page-item .page-link {
    border-radius: 50px;
    margin: 0 5px;
    border: none;
    color: #007bff;
    font-weight: 600;
    padding: 10px 18px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: all 0.3s ease-in-out;
}
.custom-pagination .page-item.active .page-link {
    background: #007bff;
    color: #fff;
    box-shadow: 0 3px 8px rgba(0,123,255,0.3);
}
.custom-pagination .page-item .page-link:hover {
    background: #0056b3;
    color: #fff;
    transform: translateY(-2px);
}
</style>
