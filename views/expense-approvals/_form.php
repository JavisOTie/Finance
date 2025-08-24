<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ExpenseApprovals $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="expense-approvals-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'expense_id')->textInput() ?>

    <?= $form->field($model, 'approval_status_id')->textInput() ?>

    <?= $form->field($model, 'approved_by')->textInput() ?>

    <?= $form->field($model, 'comments')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'decision_date')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
