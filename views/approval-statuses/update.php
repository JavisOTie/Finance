<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ApprovalStatuses $model */

$this->title = 'Update Approval Statuses: ' . $model->approval_status_id;
$this->params['breadcrumbs'][] = ['label' => 'Approval Statuses', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->approval_status_id, 'url' => ['view', 'approval_status_id' => $model->approval_status_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="approval-statuses-update">

    <!-- <h1></?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
