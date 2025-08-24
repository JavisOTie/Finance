<?php

use yii\helpers\Html;
use app\models\CashFlow;
use yii\data\Pagination;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\CashFlowSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Cash Flow Statements';
$this->params['breadcrumbs'][] = $this->title;

// Configure pagination
$pagination = new Pagination([
    'totalCount' => $dataProvider->getTotalCount(),
    'pageSize' => 6, // Number of cards per page
]);

$cashFlows = $dataProvider->getModels(); 
?>

<div class="cash-flow-cards container py-4">

    <?php foreach ($cashFlows as $model): ?>
        <?php
            $year = $model->fiscal_year;
            $branch = ArrayHelper::getValue($model, 'branch.branch_name', 'Unknown');
            $preparedBy = ArrayHelper::getValue($model, 'preparedBy.username', 'Unknown');
            $approvedBy = ArrayHelper::getValue($model, 'approvedBy.username', 'Unknown');

            $gradientColors = [
                'linear-gradient(135deg, #e0f7fa, #80deea)',
                'linear-gradient(135deg, #fff3e0, #ffb74d)',
                'linear-gradient(135deg, #f3e5f5, #ba68c8)',
                'linear-gradient(135deg, #e8f5e9, #66bb6a)',
                'linear-gradient(135deg, #ffebee, #f06292)',
            ];
        ?>
        <div class="card shadow-lg mb-4" style="background: <?= $gradientColors[$model->cashflow_id % 5] ?>; border-radius:15px; transition: transform 0.2s;">
            <div class="card-body p-4">

                <!-- Header -->
                <div class="d-flex align-items-center mb-3">
                    <img src="https://cdn5.vectorstock.com/i/1000x1000/41/69/unique-green-round-flat-isolated-push-button-vector-16734169.jpg" 
                         style="width:60px; height:60px; margin-right:20px; border-radius:50%; box-shadow: 0 0 15px rgba(0,0,0,0.3);">
                    <h4 class="mb-0 text-dark font-weight-bold">
                        CASH FLOW STATEMENT FOR THE YEAR ENDED <?= Html::encode($year) ?>
                    </h4>
                </div>

                <!-- Branch and Prepared/Approved By -->
                <div class="mb-3 text-dark">
                    <strong>Branch:</strong> <?= Html::encode($branch) ?> |
                    <strong>Prepared By:</strong> <?= Html::encode($preparedBy) ?> |
                    <strong>Approved By:</strong> <?= Html::encode($approvedBy) ?>
                </div>

                <!-- Cash Flow Sections -->
                <div class="row text-dark">

                    <!-- Operating Activities -->
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-white rounded shadow-sm h-100">
                            <h6 class="font-weight-bold">Operating Activities</h6>
                            <p>Cash In: Ksh <?= number_format($model->operating_cash_in) ?></p>
                            <p>Cash Out: Ksh <?= number_format($model->operating_cash_out) ?></p>
                            <hr>
                            <p><strong>Net: Ksh <?= number_format($model->net_operating_cash) ?></strong></p>
                        </div>
                    </div>

                    <!-- Investing Activities -->
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-white rounded shadow-sm h-100">
                            <h6 class="font-weight-bold">Investing Activities</h6>
                            <p>Cash In: Ksh <?= number_format($model->investing_cash_in) ?></p>
                            <p>Cash Out: Ksh <?= number_format($model->investing_cash_out) ?></p>
                            <hr>
                            <p><strong>Net: Ksh <?= number_format($model->net_investing_cash) ?></strong></p>
                        </div>
                    </div>

                    <!-- Financing Activities -->
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-white rounded shadow-sm h-100">
                            <h6 class="font-weight-bold">Financing Activities</h6>
                            <p>Cash In: Ksh <?= number_format($model->financing_cash_in) ?></p>
                            <p>Cash Out: Ksh <?= number_format($model->financing_cash_out) ?></p>
                            <hr>
                            <p><strong>Net: Ksh <?= number_format($model->net_financing_cash) ?></strong></p>
                        </div>
                    </div>

                </div>

                <!-- Summary -->
                <div class="mt-3 p-3 bg-white rounded shadow-sm">
                    <p><strong>Net Cash:</strong> Ksh <?= number_format($model->net_cash) ?></p>
                    <p><strong>Opening Balance:</strong> Ksh <?= number_format($model->opening_balance) ?></p>
                    <p><strong>Closing Balance:</strong> Ksh <?= number_format($model->closing_balance) ?></p>
                </div>

                <!-- Button -->
                <div class="mt-3 text-center">
                    <?= Html::a('<i class="bi bi-pencil-square"></i> Update', ['update', 'cashflow_id' => $model->cashflow_id], ['class' => 'btn btn-warning btn-lg px-5 shadow']) ?>
                </div>

            </div>
        </div>
    <?php endforeach; ?>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        <?= \yii\widgets\LinkPager::widget([
            'pagination' => $pagination,
            'maxButtonCount' => 5,
            'options' => ['class' => 'pagination pagination-lg'],
            'linkOptions' => ['class' => 'page-link'],
            'prevPageLabel' => '&laquo; Prev',
            'nextPageLabel' => 'Next &raquo;',
        ]); ?>
    </div>

</div>

<style>
.card h4, .card h6 {
    text-align: left;
}
.card:hover {
    transform: scale(1.02);
}
</style>
