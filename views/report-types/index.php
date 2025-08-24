<?php

use app\models\ReportTypes;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ReportTypesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Report Types';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-types-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Report Types', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'report_type_id',
            'type_name',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, ReportTypes $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'report_type_id' => $model->report_type_id]);
                 }
            ],
        ],
    ]); ?>


</div>
