<?php

use app\models\JournalLines;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\JournalLinesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Journal Lines';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="journal-lines-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Journal Lines', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'line_id',
            'journal_id',
            'account_id',
            'debit',
            'credit',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, JournalLines $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'line_id' => $model->line_id]);
                 }
            ],
        ],
    ]); ?>


</div>
