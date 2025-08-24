<?php

use yii\helpers\Html;
use app\models\Branches;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;
/** @var yii\web\View $this */
/** @var app\models\Customers $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $branchList List of branches for dropdown */
 $branchList = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

?>

<div class="customers-form container py-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3'], // Bootstrap 5 row with gutters
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'form-label fw-bold'],
            'inputOptions' => ['class' => 'form-control'],
            'errorOptions' => ['class' => 'text-danger small mt-1'],
        ],
    ]); ?>

    <!-- Branch Selection using Select2 -->
    <div class="col-md-6">
        <?= $form->field($model, 'branch_id')->widget(Select2::class, [
            'data' => $branchList,
            'options' => ['placeholder' => 'Select Branch'],
            'pluginOptions' => [
                'allowClear' => true,
            ],
        ]) ?>
    </div>

    <!-- Full Name -->
    <div class="col-md-6">
        <?= $form->field($model, 'full_name')->textInput(['maxlength' => true]) ?>
    </div>

    <!-- Date of Birth using Kartik DatePicker -->
   <div class="col-md-6">
    <?= $form->field($model, 'dob')->widget(DatePicker::class, [
        'type' => DatePicker::TYPE_INPUT,
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd',
            'todayHighlight' => true,
            'startView' => 'decade',      // Start with decade view
            'minViewMode' => 'days',      // Minimum selection is day
            'endDate' => date('Y-m-d'),   // Cannot select future dates
            'yearRange' => '1950:' . date('Y'), // Years from 1950 to current year
        ],
        'options' => ['placeholder' => 'Select Date of Birth'],
    ]) ?>
</div>

    <!-- Email -->
    <div class="col-md-6">
        <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
    </div>

    <!-- Phone Number -->
    <div class="col-md-6">
        <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
    </div>

    <!-- Address -->
    <div class="col-md-6">
        <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>
    </div>

    <!-- Created At using Kartik DateTimePicker -->
    <div class="col-md-6">
        <?= $form->field($model, 'created_at')->widget(DateTimePicker::class, [
            'options' => ['placeholder' => 'Select Creation Date & Time'],
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd hh:ii:ss',
                'todayHighlight' => true,
            ],
        ]) ?>
    </div>

    <div class="col-12 mt-3">
        <?= Html::submitButton('<i class="fas fa-save"></i> Save', ['class' => 'btn btn-success btn-lg rounded-pill']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
