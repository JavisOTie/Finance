<?php

use yii\helpers\Html;
use app\models\Branches;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\BalanceSheets $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="balance-sheets-form container mt-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'card p-4 shadow-lg border-0 rounded-3 bg-light']
    ]); ?>

    <h4 class="mb-4 text-primary">Balance Sheet Entry</h4>

    <!-- Branch Dropdown -->
    <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
        'data' => ArrayHelper::map(Branches::find()->all(), 'id', 'branch_name'),
        'options' => ['placeholder' => 'Select a Branch...'],
        'pluginOptions' => ['allowClear' => true],
    ])->label('Branch') ?>

    <!-- Report Date -->
    <?= $form->field($model, 'report_date')->widget(DateTimePicker::classname(), [
        'options' => ['placeholder' => 'Select report date...'],
        'pluginOptions' => [
            'autoclose' => true,
            'todayHighlight' => true,
            'format' => 'yyyy-mm-dd hh:ii:ss'
        ]
    ]); ?>

    <!-- Total Assets -->
    <?= $form->field($model, 'total_assets')->textInput([
        'maxlength' => true,
        'type' => 'number',
        'step' => '0.01',
        'id' => 'total-assets',
        'class' => 'form-control'
    ]) ?>

    <!-- Total Liabilities -->
    <?= $form->field($model, 'total_liabilities')->textInput([
        'maxlength' => true,
        'type' => 'number',
        'step' => '0.01',
        'id' => 'total-liabilities',
        'class' => 'form-control'
    ]) ?>

    <!-- Total Equity (auto-calculated) -->
    <?= $form->field($model, 'total_equity')->textInput([
        'maxlength' => true,
        'readonly' => true,
        'id' => 'total-equity',
        'class' => 'form-control bg-light'
    ])->label('Total Equity (Assets - Liabilities)') ?>

    <!-- Created At -->
    <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
        'options' => ['placeholder' => 'Select created at...'],
        'pluginOptions' => [
            'autoclose' => true,
            'todayHighlight' => true,
            'format' => 'yyyy-mm-dd hh:ii:ss'
        ]
    ]); ?>

    <!-- Submit Button -->
    <div class="form-group mt-3">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success w-100 py-2 shadow-sm']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
// Auto-calc equity in JS
$script = <<<JS
function calculateEquity() {
    let assets = parseFloat($('#total-assets').val()) || 0;
    let liabilities = parseFloat($('#total-liabilities').val()) || 0;
    let equity = assets - liabilities; 
    $('#total-equity').val(equity.toFixed(2));
}

$('#total-assets, #total-liabilities').on('input', calculateEquity);
calculateEquity(); // initialize on page load
JS;
$this->registerJs($script);
?>
