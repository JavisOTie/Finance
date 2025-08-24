<?php

use app\models\Users;
use yii\helpers\Html;
use app\models\Branches;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
$users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');


/** @var yii\web\View $this */
/** @var app\models\Employees $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $branches */
/** @var array $users */
?>

<div class="employees-form container py-4 bg-white shadow-sm rounded">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3'],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{hint}\n{error}",
            'labelOptions' => ['class' => 'form-label fw-bold'],
            'inputOptions' => ['class' => 'form-control'],
        ],
    ]); ?>

    <div class="col-md-6">
        <?= $form->field($model, 'user_id')->widget(Select2::class, [
            'data' => $users,
            'options' => ['placeholder' => 'Select User'],
            'pluginOptions' => [
                'allowClear' => true,
            ],
        ]) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'branch_id')->widget(Select2::class, [
            'data' => $branches,
            'options' => ['placeholder' => 'Select Branch'],
            'pluginOptions' => [
                'allowClear' => true,
            ],
        ]) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'full_name')->textInput(['maxlength' => true, 'placeholder' => 'Full Name']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'position')->textInput(['maxlength' => true, 'placeholder' => 'Position']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'email')->textInput(['maxlength' => true, 'placeholder' => 'Email']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true, 'placeholder' => 'Phone Number']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'hire_date')->widget(DatePicker::class, [
            'type' => DatePicker::TYPE_INPUT,
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd',
                'todayHighlight' => true,
                'endDate' => "0d", // prevent future dates
            ],
            'options' => ['placeholder' => 'Select Hire Date'],
        ]) ?>
    </div>

    <div class="col-12 mt-3">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success w-100']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
