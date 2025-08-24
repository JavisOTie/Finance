<?php

use yii\helpers\Html;
use app\models\Branches;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\Investments $model */
/** @var yii\widgets\ActiveForm $form */

$branchList = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
?>

<div class="investments-form container mt-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3'], // Bootstrap5 grid spacing
    ]); ?>

    <div class="col-md-6">
        <?= $form->field($model, 'branch_id')->widget(Select2::class, [
            'data' => $branchList,
            'options' => ['placeholder' => 'Select Branch...'],
            'pluginOptions' => [
                'allowClear' => true,
            ],
        ]); ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'investment_type')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'amount')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'start_date')->widget(DatePicker::class, [
            'options' => ['placeholder' => 'Select start date...'],
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd'
            ]
        ]); ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'maturity_date')->widget(DatePicker::class, [
            'options' => ['placeholder' => 'Select maturity date...'],
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd'
            ]
        ]); ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'status')->dropDownList([
            'Pending' => 'Pending',
            'Approved' => 'Approved',
            'Rejected' => 'Rejected',
        ], ['prompt' => 'Select Status...', 'class' => 'form-select']); ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'created_at')->widget(DateTimePicker::class, [
            'options' => ['placeholder' => 'Select created date & time...'],
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd hh:ii:ss'
            ]
        ]); ?>
    </div>

    <div class="form-group col-12">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success px-4 py-2']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
