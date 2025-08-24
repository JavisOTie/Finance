<?php

use yii\helpers\Html;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ApprovalStatuses $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="approval-statuses-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'status_name')->widget(Select2::class, [
        'data' => [
            'Pending' => 'Pending',
            'In Review' => 'In Review',
            'Approved' => 'Approved',
            'Rejected' => 'Rejected',
            'Cancelled' => 'Cancelled',
            'On Hold' => 'On Hold',
            'Needs Revision' => 'Needs Revision',
            'Verified' => 'Verified',
            'Escalated' => 'Escalated',
            'Completed' => 'Completed',
        ],
        'options' => ['placeholder' => 'Select approval status...'],
        'pluginOptions' => [
            'allowClear' => true,
        ],
    ]); ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
