<?php

use app\models\Users;
use yii\helpers\Html;
use app\models\Branches;

use app\models\Products;
use kartik\date\DatePicker;
use kartik\select2\Select2;

use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\ExpenseCategories;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\Expenses $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="expenses-form container mt-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'card p-4 shadow-lg rounded bg-light']
    ]); ?>

    <h4 class="mb-3 text-center text-primary">Expenses Entry Form</h4>

    <!-- Branch -->
    <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
        'data' => ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name'),
        'options' => ['placeholder' => 'Select Branch...'],
        'pluginOptions' => ['allowClear' => true],
    ]); ?>

    <!-- Expense Category -->
    <?= $form->field($model, 'category_id')->widget(Select2::classname(), [
        'data' => ArrayHelper::map(ExpenseCategories::find()->all(), 'category_id', 'category_name'),
        'options' => ['placeholder' => 'Select Expense Category...'],
        'pluginOptions' => ['allowClear' => true],
    ]); ?>

    <!-- Product -->
    <?= $form->field($model, 'product_id')->widget(Select2::classname(), [
        'data' => ArrayHelper::map(Products::find()->all(), 'product_id', 'product_name'),
        'options' => ['placeholder' => 'Select Product...'],
        'pluginOptions' => ['allowClear' => true],
    ]); ?>

    <!-- Amount -->
    <?= $form->field($model, 'amount')->textInput([
        'maxlength' => true,
        'class' => 'form-control form-control-lg'
    ]) ?>

    <!-- Expense Date -->
    <?= $form->field($model, 'expense_date')->widget(DatePicker::classname(), [
        'options' => ['placeholder' => 'Select Expense Date...'],
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd'
        ]
    ]); ?>

    <!-- Description -->
    <?= $form->field($model, 'description')->textarea([
        'maxlength' => true,
        'rows' => 3,
        'class' => 'form-control form-control-lg'
    ]) ?>

    <!-- Created By -->
    <?= $form->field($model, 'created_by')->widget(Select2::classname(), [
        'data' => ArrayHelper::map(Users::find()->all(), 'user_id', 'username'),
        'options' => ['placeholder' => 'Select User...'],
        'pluginOptions' => ['allowClear' => true],
    ]); ?>

    <!-- Created At -->
    <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
        'options' => ['placeholder' => 'Select Created Date & Time...'],
        'pluginOptions' => [
            'autoclose' => true,
            'todayHighlight' => true,
            'format' => 'yyyy-mm-dd hh:ii:ss'
        ]
    ]); ?>

    <!-- Submit -->
    <div class="form-group text-center mt-4">
        <?= Html::submitButton('Save Expense', ['class' => 'btn btn-success btn-lg px-5 shadow']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
