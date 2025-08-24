<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Investments $model */

$this->title = $model->investment_id;
$this->params['breadcrumbs'][] = ['label' => 'Investments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="investments-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'investment_id' => $model->investment_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'investment_id' => $model->investment_id], [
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
            'investment_id',
            'branch_id',
            'investment_type',
            'amount',
            'start_date',
            'maturity_date',
            'status',
            'created_at',
        ],
    ]) ?>

</div>
