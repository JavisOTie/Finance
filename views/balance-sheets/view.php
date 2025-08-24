<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\BalanceSheets $model */

$this->title = $model->sheet_id;
$this->params['breadcrumbs'][] = ['label' => 'Balance Sheets', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="balance-sheets-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'sheet_id' => $model->sheet_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'sheet_id' => $model->sheet_id], [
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
            'sheet_id',
            'branch_id',
            'report_date',
            'total_assets',
            'total_liabilities',
            'total_equity',
            'created_at',
        ],
    ]) ?>

</div>
