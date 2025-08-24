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
/** @var app\models\FinancialReports $model */
/** @var yii\widgets\ActiveForm $form */

// Prepare dropdown data
$branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
$users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');

?>

<div class="financial-reports-form container mt-4 p-4 shadow rounded bg-light">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3']
    ]); ?>

    <div class="col-md-6">
        <?= $form->field($model, 'branch_id')->widget(Select2::class, [
            'data' => $branches,
            'options' => ['placeholder' => 'Select Branch...'],
            'pluginOptions' => ['allowClear' => true],
        ]); ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'report_type')->dropDownList([
            'income_statement' => 'Income Statement',
            'cash_flow' => 'Cash Flow',
            'audit' => 'Audit',
        ], ['prompt' => 'Select Report Type']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'period_start')->widget(DatePicker::class, [
            'options' => ['placeholder' => 'Select start date...'],
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd',
                'todayHighlight' => true,
            ],
        ]); ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'period_end')->widget(DatePicker::class, [
            'options' => ['placeholder' => 'Select end date...'],
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd',
                'todayHighlight' => true,
            ],
        ]); ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'created_by')->widget(Select2::class, [
            'data' => $users,
            'options' => ['placeholder' => 'Select User...'],
            'pluginOptions' => ['allowClear' => true],
        ]); ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'created_at')->widget(DateTimePicker::class, [
            'options' => ['placeholder' => 'Select Created Time...'],
            'pluginOptions' => [
                'autoclose' => true,
                'todayHighlight' => true,
                'format' => 'yyyy-mm-dd hh:ii:ss',
            ],
        ]); ?>
    </div>

    <div class="col-12 text-end">
        <?= Html::submitButton('Save Report', ['class' => 'btn btn-success btn-lg shadow']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
