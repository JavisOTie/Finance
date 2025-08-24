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
/** @var app\models\IncomeStatement $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $branches */
/** @var array $users */
// Fetch branches and users for dropdowns
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
?>

<div class="income-statement-form card shadow p-4 rounded-3">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'needs-validation'],
    ]); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'branch_id')->widget(Select2::class, [
                'data' => $branches,
                'options' => ['placeholder' => 'Select Branch...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'prepared_by')->widget(Select2::class, [
                'data' => $users,
                'options' => ['placeholder' => 'Select Prepared By...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'approved_by')->widget(Select2::class, [
                'data' => $users,
                'options' => ['placeholder' => 'Select Approved By...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'period_start')->widget(DatePicker::class, [
                'options' => ['placeholder' => 'Select Start Date...'],
                'pluginOptions' => ['autoclose' => true, 'format' => 'yyyy-mm-dd']
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'period_end')->widget(DatePicker::class, [
                'options' => ['placeholder' => 'Select End Date...'],
                'pluginOptions' => ['autoclose' => true, 'format' => 'yyyy-mm-dd']
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'approved_at')->widget(DateTimePicker::class, [
                'options' => ['placeholder' => 'Select Approved Date & Time...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd hh:ii:ss',
                    'todayHighlight' => true,
                ]
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'generated_at')->widget(DateTimePicker::class, [
                'options' => ['placeholder' => 'Select Generated Date & Time...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd hh:ii:ss',
                    'todayHighlight' => true,
                ]
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'revenue_services')->textInput(['type' => 'number', 'step' => '0.01', 'class'=>'form-control calc-field', 'data-target'=>'total_revenue']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'revenue_products')->textInput(['type' => 'number', 'step' => '0.01', 'class'=>'form-control calc-field', 'data-target'=>'total_revenue']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'other_income')->textInput(['type' => 'number', 'step' => '0.01', 'class'=>'form-control calc-field', 'data-target'=>'total_revenue']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'expense_salaries')->textInput(['type' => 'number', 'step' => '0.01', 'class'=>'form-control calc-field', 'data-target'=>'total_expense']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'expense_rent')->textInput(['type' => 'number', 'step' => '0.01', 'class'=>'form-control calc-field', 'data-target'=>'total_expense']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'expense_utilities')->textInput(['type' => 'number', 'step' => '0.01', 'class'=>'form-control calc-field', 'data-target'=>'total_expense']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'expense_marketing')->textInput(['type' => 'number', 'step' => '0.01', 'class'=>'form-control calc-field', 'data-target'=>'total_expense']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'expense_misc')->textInput(['type' => 'number', 'step' => '0.01', 'class'=>'form-control calc-field', 'data-target'=>'total_expense']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'total_revenue')->textInput(['readonly'=>true, 'class'=>'form-control', 'id'=>'total_revenue']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'total_expense')->textInput(['readonly'=>true, 'class'=>'form-control', 'id'=>'total_expense']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'gross_profit')->textInput(['readonly'=>true, 'class'=>'form-control', 'id'=>'gross_profit']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'profit_margin')->textInput(['readonly'=>true, 'class'=>'form-control', 'id'=>'profit_margin']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'net_income')->textInput(['readonly'=>true, 'class'=>'form-control', 'id'=>'net_income']) ?>
        </div>
    </div>

    <?= $form->field($model, 'notes')->textarea(['rows' => 4]) ?>

    <div class="form-group mt-4">
        <?= Html::submitButton('💾 Save Income Statement', ['class' => 'btn btn-success btn-lg w-100']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
$script = <<<JS
function calculateIncomeStatement() {
    let revenue = 0;
    let expense = 0;

    // Sum revenue fields
    $('[data-target="total_revenue"]').each(function() {
        revenue += parseFloat($(this).val()) || 0;
    });
    $('#total_revenue').val(revenue.toFixed(2));

    // Sum expense fields
    $('[data-target="total_expense"]').each(function() {
        expense += parseFloat($(this).val()) || 0;
    });
    $('#total_expense').val(expense.toFixed(2));

    // Gross profit
    let gross = revenue - expense;
    $('#gross_profit').val(gross.toFixed(2));

    // Profit margin
    let margin = revenue != 0 ? (gross / revenue) * 100 : 0;
    $('#profit_margin').val(margin.toFixed(2));

    // Net income
    $('#net_income').val(gross.toFixed(2));
}

// Trigger calculation on input
$('.calc-field').on('input', calculateIncomeStatement);

// Initial calculation
calculateIncomeStatement();
JS;
$this->registerJs($script);
?>
