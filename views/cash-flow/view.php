<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\CashFlow $model */

$this->title = $model->cashflow_id;
$this->params['breadcrumbs'][] = ['label' => 'Cash Flows', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="cash-flow-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'cashflow_id' => $model->cashflow_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'cashflow_id' => $model->cashflow_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'cashflow_id',
            'branch_id',
            'currency_code',
            'period_start',
            'period_end',
            'fiscal_year',
            'fiscal_quarter',
            'opening_balance',
            'cash_in',
            'cash_out',
            'operating_cash_in',
            'operating_cash_out',
            'investing_cash_in',
            'investing_cash_out',
            'financing_cash_in',
            'financing_cash_out',
            'net_operating_cash',
            'net_investing_cash',
            'net_financing_cash',
            'net_cash',
            'closing_balance',
            'prepared_by',
            'approved_by',
            'status',
            'notes:ntext',
            'generated_at',
            'updated_at',
            'approved_at',
        ],
    ]) ?>

</div>
