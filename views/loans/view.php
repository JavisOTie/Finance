<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Loans $model */

$this->title = $model->loan_id;
$this->params['breadcrumbs'][] = ['label' => 'Loans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="loans-view">

    <!-- <h1></?= Html::encode($this->title) ?></h1> -->

    <p>
        <?= Html::a('Update', ['update', 'loan_id' => $model->loan_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'loan_id' => $model->loan_id], [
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
            'loan_id',
            'branch_id',
            'customer_id',
            'borrower_name',
            'loan_amount',
            'interest_rate',
            'start_date',
            'due_date',
            'status',
            'created_at',
        ],
    ]) ?>

</div>
