<?php

use yii\helpers\Html;
use app\models\Branches;
use app\models\Customers;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\Loans $model */
/** @var yii\widgets\ActiveForm $form */

// ✅ Prepare dropdown lists
$branches  = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
$customers = ArrayHelper::map(Customers::find()->all(), 'customer_id', 'full_name');

?>

<div class="loans-form container mt-4">

    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Loan Information</h4>
        </div>
        <div class="card-body">

            <?php $form = ActiveForm::begin([
                'options' => ['class' => 'needs-validation'],
            ]); ?>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
                        'data' => $branches,
                        'options' => ['placeholder' => 'Select a Branch...'],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'customer_id')->widget(Select2::classname(), [
                        'data' => $customers,
                        'options' => ['placeholder' => 'Select a Customer...'],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'borrower_name')->textInput([
                        'maxlength' => true, 
                        'placeholder' => 'Borrower Full Name'
                    ]) ?>
                </div>

                <div class="col-md-3">
                    <?= $form->field($model, 'loan_amount')->textInput([
                        'maxlength' => true, 
                        'placeholder' => 'KES Amount (e.g. 50000)'
                    ])->label('Loan Amount (KES)') ?>
                </div>

                <div class="col-md-3">
                    <?= $form->field($model, 'interest_rate')->textInput([
                        'maxlength' => true, 
                        'placeholder' => 'Interest %'
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($model, 'start_date')->widget(DatePicker::classname(), [
                        'options' => ['placeholder' => 'Select Start Date'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd'
                        ]
                    ]) ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'due_date')->widget(DatePicker::classname(), [
                        'options' => ['placeholder' => 'Select Due Date'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd'
                        ]
                    ]) ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
                        'options' => ['placeholder' => 'Select Created At'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd hh:ii:ss'
                        ]
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'status')->dropDownList([
                        'Pending' => 'Pending',
                        'Approved' => 'Approved',
                        'Rejected' => 'Rejected',
                        'Closed' => 'Closed'
                    ], ['prompt' => 'Select Status']) ?>
                </div>
            </div>

            <div class="form-group text-end mt-3">
                <?= Html::submitButton('Save Loan', ['class' => 'btn btn-success px-4']) ?>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>

</div>
