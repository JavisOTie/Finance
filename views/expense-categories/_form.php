<?php

use yii\helpers\Html;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ExpenseCategories $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="expense-categories-form container py-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'card shadow-sm p-4'],
    ]); ?>

    <h4 class="mb-4 text-primary">Add / Update Expense Category</h4>

    <?php
    $expenseOptions = [
        'Salaries and Wages' => 'Salaries and Wages',
        'Rent or Lease' => 'Rent or Lease',
        'Utilities (Electricity, Water, Internet)' => 'Utilities (Electricity, Water, Internet)',
        'Office Supplies and Materials' => 'Office Supplies and Materials',
        'Maintenance and Repairs' => 'Maintenance and Repairs',
        'Insurance' => 'Insurance',
        'Marketing and Advertising' => 'Marketing and Advertising',
        'Travel and Transportation' => 'Travel and Transportation',
        'Professional Fees (Accounting, Legal, Consulting)' => 'Professional Fees (Accounting, Legal, Consulting)',
        'Training and Development' => 'Training and Development',
        'Subscriptions and Licenses' => 'Subscriptions and Licenses',
        'Office Equipment (Computers, Furniture)' => 'Office Equipment (Computers, Furniture)',
        'Postage and Communication' => 'Postage and Communication',
        'Interest Expense' => 'Interest Expense',
        'Bank Charges and Fees' => 'Bank Charges and Fees',
        'Depreciation and Amortization' => 'Depreciation and Amortization',
        'Bad Debts and Allowance for Doubtful Accounts' => 'Bad Debts and Allowance for Doubtful Accounts',
        'Donations and Charitable Contributions' => 'Donations and Charitable Contributions',
        'Penalties and Fines' => 'Penalties and Fines',
        'Research and Development' => 'Research and Development',
        'Employee Welfare and Events' => 'Employee Welfare and Events',
        'Miscellaneous and Other Expenses' => 'Miscellaneous and Other Expenses',
    ];
    ?>

    <?= $form->field($model, 'category_name')->widget(Select2::class, [
        'data' => $expenseOptions,
        'options' => [
            'placeholder' => 'Select an expense category...',
        ],
        'pluginOptions' => [
            'allowClear' => true,
            'width' => '100%',
        ],
    ]); ?>

    <div class="form-group mt-4">
        <?= Html::submitButton('<i class="bi bi-save"></i> Save', ['class' => 'btn btn-success btn-lg px-5']) ?>
        <?= Html::a('<i class="bi bi-x-circle"></i> Cancel', ['index'], ['class' => 'btn btn-secondary btn-lg px-5 ms-2']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<style>
.expense-categories-form .select2-container--default .select2-selection--single {
    height: 50px;
    border-radius: 10px;
    padding: 8px 12px;
    font-size: 16px;
}

.expense-categories-form .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 32px;
}

.expense-categories-form .card {
    border-radius: 15px;
}

.expense-categories-form h4 {
    font-weight: 600;
}

</style>
