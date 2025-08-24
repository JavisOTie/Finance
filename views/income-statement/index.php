<?php

use yii\helpers\Url;
use yii\helpers\Html;
use app\models\IncomeStatement;

/** @var yii\web\View $this */
/** @var app\models\IncomeStatementSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Income Statements';
$this->params['breadcrumbs'][] = $this->title;

$companyName = 'Unique Company'; 
$iconUrl = 'https://cdn5.vectorstock.com/i/1000x1000/59/24/unique-paper-word-sign-with-colorful-spectrum-vector-48365924.jpg';

?>

<div class="income-statement-index p-4" style="background: linear-gradient(to right, #6a11cb, #2575fc); color: #fff; border-radius: 15px;">

    <div class="d-flex align-items-center mb-4">
        <img src="<?= $iconUrl ?>" alt="Company Logo" style="width: 60px; height:60px; object-fit:cover; border-radius:10px; margin-right:15px;">
        <h1 class="mb-0"><?= Html::encode($companyName) ?></h1>
    </div>

    <div class="d-flex justify-content-between mb-4">
        <div>
            <strong>Period Start:</strong> <?= $searchModel->period_start ?? 'N/A' ?><br>
            <strong>Period End:</strong> <?= $searchModel->period_end ?? 'N/A' ?><br>
            <strong>Date/Time:</strong> <?= date('d M Y, H:i:s') ?>
        </div>
        <div>
            <?= Html::a('Create Income Statement', ['create'], ['class' => 'btn btn-light']) ?>
        </div>
    </div>

    <div class="row">
        <?php foreach ($dataProvider->getModels() as $model): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow p-3" style="background-color: #f8f9fa; color:#000; border-radius:12px;">
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= $iconUrl ?>" alt="Logo" style="width:50px; height:50px; object-fit:cover; border-radius:8px; margin-right:10px;">
                        <h4 class="mb-0"><?= Html::encode($companyName) ?> - <?= $model->branch ? $model->branch->branch_name : 'Branch N/A' ?></h4>
                    </div>

                    <p><strong>Period:</strong> <?= $model->period_start ?> to <?= $model->period_end ?></p>

                    <table class="table table-sm table-borderless mb-2">
                        <tbody>
                            <tr>
                                <th>Total Revenue</th>
                                <td>Ksh <?= number_format($model->total_revenue) ?></td>
                            </tr>
                            <tr>
                                <th>Service Revenue</th>
                                <td>Ksh <?= number_format($model->revenue_services) ?></td>
                            </tr>
                            <tr>
                                <th>Products Revenue</th>
                                <td>Ksh <?= number_format($model->revenue_products) ?></td>
                            </tr>
                            <tr>
                                <th>Other Income</th>
                                <td>Ksh <?= number_format($model->other_income) ?></td>
                            </tr>
                            <tr>
                                <th>Total Expense</th>
                                <td>Ksh <?= number_format($model->total_expense) ?></td>
                            </tr>
                            <tr>
                                <th>Salaries</th>
                                <td>Ksh <?= number_format($model->expense_salaries) ?></td>
                            </tr>
                            <tr>
                                <th>Rent</th>
                                <td>Ksh <?= number_format($model->expense_rent) ?></td>
                            </tr>
                            <tr>
                                <th>Gross Profit</th>
                                <td><strong>Ksh <?= number_format($model->gross_profit) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Net Income</th>
                                <td><strong>Ksh <?= number_format($model->net_income) ?></strong></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="text-end">
                        <?= Html::a('Update', ['update', 'statement_id' => $model->statement_id], ['class' => 'btn btn-primary btn-sm']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>
