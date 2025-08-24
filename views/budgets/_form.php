<?php

use yii\helpers\Html;
use app\models\Branches;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\ExpenseCategories;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\Budgets $model */
/** @var yii\widgets\ActiveForm $form */

// Map data
$branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
$categories = ArrayHelper::map(ExpenseCategories::find()->all(), 'category_id', 'category_name');
?>

<div class="budgets-form card shadow p-4 rounded-3">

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
            <?= $form->field($model, 'category_id')->widget(Select2::class, [
                'data' => $categories,
                'options' => ['placeholder' => 'Select Category...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'period_year')->dropDownList(
                array_combine(range(2003, date('Y') + 5), range(2003, date('Y') + 5)),
                ['prompt' => 'Select Year', 'class' => 'form-select']
            ) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'period_month')->dropDownList([
                1 => 'January',
                2 => 'February',
                3 => 'March',
                4 => 'April',
                5 => 'May',
                6 => 'June',
                7 => 'July',
                8 => 'August',
                9 => 'September',
                10 => 'October',
                11 => 'November',
                12 => 'December',
            ], ['prompt' => 'Select Month', 'class' => 'form-select']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'amount')->textInput([
                'maxlength' => true,
                'type' => 'number',
                'step' => '0.01',
                'class' => 'form-control',
            ]) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'created_at')->widget(DateTimePicker::class, [
                'options' => ['placeholder' => 'Select date & time...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd hh:ii:ss'
                ]
            ]) ?>
        </div>
    </div>

    <div class="form-group mt-4">
        <?= Html::submitButton('💾 Save Budget', ['class' => 'btn btn-success btn-lg w-100']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
