<?php

use yii\helpers\Html;
use app\models\Branches;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use app\models\ProductTypes;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\Products $model */
/** @var yii\widgets\ActiveForm $form */

// Fetch Branches and Product Types
$branches = Branches::find()->all();
$branchList = ArrayHelper::map($branches, 'branch_id', 'branch_name');

$productTypes = ProductTypes::find()->all();
$productTypeList = ArrayHelper::map($productTypes, 'product_type_id', 'type_name');
?>

<div class="products-form container mt-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'card p-4 shadow rounded'],
    ]); ?>

    <h4 class="mb-3 text-primary">Product Form</h4>

    <!-- Branch Select2 -->
    <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
        'data' => $branchList,
        'options' => ['placeholder' => 'Select a Branch...'],
        'pluginOptions' => ['allowClear' => true],
    ]); ?>

    <!-- Product Type Select2 -->
    <?= $form->field($model, 'product_type_id')->widget(Select2::classname(), [
        'data' => $productTypeList,
        'options' => ['placeholder' => 'Select Product Type...'],
        'pluginOptions' => ['allowClear' => true],
    ]); ?>

    <?= $form->field($model, 'product_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>

    <?= $form->field($model, 'interest_rate')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>

    <?= $form->field($model, 'minimum_balance')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>

    <!-- Created At (Always visible on create/update) -->
    <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
        'options' => ['placeholder' => 'Select creation date & time...'],
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd hh:ii:ss',
            'todayHighlight' => true,
        ]
    ]); ?>

    <!-- Updated At (Only visible on update) -->
    <?php if (!$model->isNewRecord): ?>
        <?= $form->field($model, 'updated_at')->widget(DateTimePicker::classname(), [
            'options' => ['placeholder' => 'Select update date & time...'],
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd hh:ii:ss',
                'todayHighlight' => true,
            ]
        ]); ?>
    <?php endif; ?>

    <div class="form-group mt-3">
        <?= Html::submitButton($model->isNewRecord ? 'Create Product' : 'Update Product', [
            'class' => $model->isNewRecord ? 'btn btn-success btn-lg' : 'btn btn-primary btn-lg'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
