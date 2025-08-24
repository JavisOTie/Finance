<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\IncomeStatements $model */

$this->title = $model->statement_id;
$this->params['breadcrumbs'][] = ['label' => 'Income Statements', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="income-statements-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'statement_id' => $model->statement_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'statement_id' => $model->statement_id], [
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
            'statement_id',
            'branch_id',
            'period_start',
            'period_end',
            'total_revenue',
            'total_expense',
            'net_income',
            'generated_at',
        ],
    ]) ?>

</div>
