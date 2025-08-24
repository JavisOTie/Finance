<?php

use yii\helpers\Html;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\AccountTypes $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="account-types-form container mt-4">

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Create / Edit Account Type</h5>
        </div>
        <div class="card-body">

            <?php $form = ActiveForm::begin([
                'options' => ['class' => 'needs-validation', 'novalidate' => true],
            ]); ?>

            <div class="mb-3">
                <?= $form->field($model, 'type_name')->widget(Select2::classname(), [
                    'data' => [
                        'Cash' => 'Cash',
                        'Bank Account' => 'Bank Account',
                        'Credit Card' => 'Credit Card',
                        'Savings Account' => 'Savings Account',
                        'Loan Account' => 'Loan Account',
                        'Investment Account' => 'Investment Account',
                        'Mobile Money' => 'Mobile Money',
                        'Prepaid Card' => 'Prepaid Card',
                        'Expense Account' => 'Expense Account',
                        'Income Account' => 'Income Account',
                        'Petty Cash' => 'Petty Cash',
                        'Insurance Account' => 'Insurance Account',
                        'Mortgage Account' => 'Mortgage Account',
                        'Business Account' => 'Business Account',
                        'Other Assets' => 'Other Assets',
                    ],
                    'options' => [
                        'placeholder' => 'Select an account type...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true,
                    ],
                ])->label('Account Type'); ?>
            </div>

            <div class="form-group text-end">
                <?= Html::submitButton('<i class="bi bi-save"></i> Save', [
                    'class' => 'btn btn-success px-4'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
