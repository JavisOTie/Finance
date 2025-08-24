<?php

use app\models\Users;
use yii\helpers\Html;
use app\models\Vendors;
use app\models\Branches;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\PurchaseOrders $model */
/** @var yii\widgets\ActiveForm $form */

// ✅ Fetch data for dropdowns
$branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
$vendors  = ArrayHelper::map(Vendors::find()->all(), 'vendor_id', 'vendor_name');
$users    = ArrayHelper::map(Users::find()->all(), 'user_id', 'username'); // adjust fields if needed
?>

<div class="purchase-orders-form container mt-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'card shadow-lg p-4 rounded-3 bg-light']
    ]); ?>

    <h4 class="mb-4 text-center text-primary">📝 Purchase Order Form</h4>

    <div class="row g-3">
        <div class="col-md-6">
            <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
                'data' => $branches,
                'options' => ['placeholder' => 'Select Branch...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'vendor_id')->widget(Select2::classname(), [
                'data' => $vendors,
                'options' => ['placeholder' => 'Select Vendor...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'order_date')->widget(DatePicker::classname(), [
                'options' => ['placeholder' => 'Select order date...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd'
                ]
            ]) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'status')->textInput(['maxlength' => true, 'placeholder' => 'Enter status']) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'total_amount')->textInput(['maxlength' => true, 'placeholder' => 'Enter total amount']) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'created_by')->widget(Select2::classname(), [
                'data' => $users,
                'options' => ['placeholder' => 'Select User...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Select created date & time...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd hh:ii:ss'
                ]
            ]) ?>
        </div>
    </div>

    <div class="form-group text-center mt-4">
        <?= Html::submitButton('<i class="bi bi-save"></i> Save Order', [
            'class' => 'btn btn-primary btn-lg px-5 shadow-sm'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
