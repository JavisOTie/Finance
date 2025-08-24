<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\JournalLines $model */

$this->title = $model->line_id;
$this->params['breadcrumbs'][] = ['label' => 'Journal Lines', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="journal-lines-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'line_id' => $model->line_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'line_id' => $model->line_id], [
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
            'line_id',
            'journal_id',
            'account_id',
            'debit',
            'credit',
        ],
    ]) ?>

</div>
