<?php

use app\models\Users;
use yii\helpers\Html;
use app\models\Branches;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\AuditLogs $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="audit-logs-form container py-4">
    <div class="card shadow-lg rounded-3 border-0">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Audit Logs Form</h4>
        </div>
        <div class="card-body p-4">

            <?php $form = ActiveForm::begin([
                'options' => ['class' => 'needs-validation'],
            ]); ?>

            <!-- Branch Selection -->
            <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name'),
                'options' => ['placeholder' => 'Select a Branch...'],
                'pluginOptions' => ['allowClear' => true],
            ])->label('Branch') ?>

            <!-- User Selection -->
            <?= $form->field($model, 'user_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Users::find()->all(), 'user_id', 'username'),
                'options' => ['placeholder' => 'Select a User...'],
                'pluginOptions' => ['allowClear' => true],
            ])->label('User') ?>

            <!-- Action -->
            <?= $form->field($model, 'action')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter the action performed...',
                'class' => 'form-control form-control-lg'
            ])->label('Action Performed') ?>

            <!-- IP Address -->
            <?= $form->field($model, 'ip_address')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter  Address...',
                'class' => 'form-control form-control-lg'
            ])->label('IP Address') ?>

            <!-- Created At -->
            <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Select date and time...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd hh:ii:ss'
                ]
            ])->label('Created At') ?>

            <!-- Submit Button -->
            <div class="form-group text-center mt-4">
                <?= Html::submitButton('<i class="bi bi-save"></i> Save', [
                    'class' => 'btn btn-lg btn-success px-5 shadow-sm'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
