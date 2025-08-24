<?php

use app\models\Users;
use yii\helpers\Html;
use app\models\Branches;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\CashFlow $model */
/** @var yii\widgets\ActiveForm $form */
$years = array_combine(range(date('Y'), 2003), range(date('Y'), 2003));
?>

<div class="cash-flow-form card shadow-lg p-4 rounded bg-light">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3'],
    ]); ?>

    <!-- Branch -->
    <div class="col-md-6">
        <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
            'data' => ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name'),
            'options' => ['placeholder' => 'Select Branch...'],
            'pluginOptions' => ['allowClear' => true],
        ]); ?>
    </div>

    <!-- Currency -->
    <div class="col-md-6">
        <?= $form->field($model, 'currency_code')->textInput(['maxlength' => true]) ?>
    </div>

    <!-- Period Start & End -->
    <div class="col-md-6">
        <?= $form->field($model, 'period_start')->widget(DatePicker::classname(), [
            'options' => ['placeholder' => 'Select start date...'],
            'pluginOptions' => ['autoclose' => true, 'format' => 'yyyy-mm-dd']
        ]); ?>
    </div>
    <div class="col-md-6">
        <?= $form->field($model, 'period_end')->widget(DatePicker::classname(), [
            'options' => ['placeholder' => 'Select end date...'],
            'pluginOptions' => ['autoclose' => true, 'format' => 'yyyy-mm-dd']
        ]); ?>
    </div>

    <!-- Fiscal Year & Quarter -->
    <div class="col-md-6">
        <?= $form->field($model, 'fiscal_year')->widget(Select2::classname(), [
            'data' => $years,
            'options' => ['placeholder' => 'Select Fiscal Year...'],
            'pluginOptions' => ['allowClear' => true],
        ]) ?>
    </div>
    <div class="col-md-6">
        <?= $form->field($model, 'fiscal_quarter')->dropDownList([
            'Q1' => 'Q1', 'Q2' => 'Q2', 'Q3' => 'Q3', 'Q4' => 'Q4'
        ], ['prompt' => 'Select Quarter']) ?>
    </div>

    <!-- Cash Balances -->
    <div class="col-md-6"><?= $form->field($model, 'opening_balance')->textInput(['maxlength' => true]) ?></div>
    <div class="col-md-6"><?= $form->field($model, 'closing_balance')->textInput(['maxlength' => true]) ?></div>

    <!-- Cash Flow Details -->
    <div class="col-md-6"><?= $form->field($model, 'cash_in')->textInput(['maxlength' => true]) ?></div>
    <div class="col-md-6"><?= $form->field($model, 'cash_out')->textInput(['maxlength' => true]) ?></div>

    <div class="col-md-6"><?= $form->field($model, 'operating_cash_in')->textInput(['maxlength' => true]) ?></div>
    <div class="col-md-6"><?= $form->field($model, 'operating_cash_out')->textInput(['maxlength' => true]) ?></div>

    <div class="col-md-6"><?= $form->field($model, 'investing_cash_in')->textInput(['maxlength' => true]) ?></div>
    <div class="col-md-6"><?= $form->field($model, 'investing_cash_out')->textInput(['maxlength' => true]) ?></div>

    <div class="col-md-6"><?= $form->field($model, 'financing_cash_in')->textInput(['maxlength' => true]) ?></div>
    <div class="col-md-6"><?= $form->field($model, 'financing_cash_out')->textInput(['maxlength' => true]) ?></div>

    <!-- Net Cash Results -->
    <div class="col-md-4"><?= $form->field($model, 'net_operating_cash')->textInput(['maxlength' => true]) ?></div>
    <div class="col-md-4"><?= $form->field($model, 'net_investing_cash')->textInput(['maxlength' => true]) ?></div>
    <div class="col-md-4"><?= $form->field($model, 'net_financing_cash')->textInput(['maxlength' => true]) ?></div>
    <div class="col-md-12"><?= $form->field($model, 'net_cash')->textInput(['maxlength' => true]) ?></div>

    <!-- Prepared & Approved By -->
    <div class="col-md-6">
        <?= $form->field($model, 'prepared_by')->widget(Select2::classname(), [
            'data' => ArrayHelper::map(Users::find()->all(), 'user_id', 'username'),
            'options' => ['placeholder' => 'Select Preparer...'],
            'pluginOptions' => ['allowClear' => true],
        ]); ?>
    </div>
    <div class="col-md-6">
        <?= $form->field($model, 'approved_by')->widget(Select2::classname(), [
            'data' => ArrayHelper::map(Users::find()->all(), 'user_id', 'username'),
            'options' => ['placeholder' => 'Select Approver...'],
            'pluginOptions' => ['allowClear' => true],
        ]); ?>
    </div>

    <!-- Status -->
    <div class="col-md-6">
        <?= $form->field($model, 'status')->widget(Select2::classname(), [
            'data' => [
                'draft' => 'Draft',
                'review' => 'Review',
                'approved' => 'Approved',
                'rejected' => 'Rejected',
            ],
            'options' => ['placeholder' => 'Select Status...'],
            'pluginOptions' => ['allowClear' => true],
        ]); ?>
    </div>

    <!-- Notes -->
    <div class="col-md-12">
        <?= $form->field($model, 'notes')->textarea(['rows' => 4, 'class' => 'form-control rounded']) ?>
    </div>

    <!-- DateTime Fields -->
    <div class="col-md-6">
        <?= $form->field($model, 'generated_at')->widget(DateTimePicker::classname(), [
            'options' => ['placeholder' => 'Select generated time...'],
            'pluginOptions' => ['autoclose' => true, 'format' => 'yyyy-mm-dd hh:ii:ss']
        ]); ?>
    </div>
    <div class="col-md-6">
        <?= $form->field($model, 'approved_at')->widget(DateTimePicker::classname(), [
            'options' => ['placeholder' => 'Select approval time...'],
            'pluginOptions' => ['autoclose' => true, 'format' => 'yyyy-mm-dd hh:ii:ss']
        ]); ?>
    </div>

    <!-- Submit -->
    <div class="col-12 text-center mt-4">
        <?= Html::submitButton('<i class="bi bi-save"></i> Save Record', ['class' => 'btn btn-primary btn-lg shadow px-5']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
