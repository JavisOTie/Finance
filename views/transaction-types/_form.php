<?php

use yii\helpers\Html;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\TransactionTypes $model */
/** @var yii\widgets\ActiveForm $form */

// Predefined transaction types with debit/credit info
$transactionTypes = [
    'Cash deposit (credit)',
    'Cheque deposit (credit)',
    'Salary credit (credit)',
    'Internal transfer in (credit)',
    'Interbank transfer in (credit)',
    'Interest credited (credit)',
    'Cashback credited (credit)',
    'Loan disbursement (credit)',
    'Cash withdrawal (debit)',
    'ATM withdrawal (debit)',
    'Cheque withdrawal (debit)',
    'Internal transfer out (debit)',
    'Interbank transfer out (debit)',
    'Bill payment (debit)',
    'Loan EMI deduction (debit)',
    'Credit card payment (debit)',
    'Standing order (debit)',
    'POS payment (debit)',
    'Online payment (debit)',
    'Service charge (debit)',
    'Maintenance fee (debit)',
    'Cheque dishonour fee (debit)',
    'Remittance (debit)',
    'Currency conversion (debit)',
];

// Map as key => value for Select2
$transactionTypesMap = array_combine($transactionTypes, $transactionTypes);

?>

<div class="transaction-types-form container py-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'needs-validation', 'novalidate' => true]
    ]); ?>

    <div class="row mb-3">
        <div class="col-md-12">
            <?= $form->field($model, 'transaction_type_name')->widget(Select2::class, [
                'data' => $transactionTypesMap,
                'options' => [
                    'placeholder' => 'Select a transaction type...',
                    'class' => 'form-select form-select-lg'
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ])->label('Transaction Type') ?>
        </div>
    </div>

    <div class="form-group mt-3">
        <?= Html::submitButton('<i class="bi bi-save"></i> Save', [
            'class' => 'btn btn-success btn-lg'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
// Optional: client-side validation for debit types (for example, prevent saving if account balance < 0)
// This can also be handled in TransactionsController when saving the transaction.
$script = <<<JS
$('#transactiontypes-transaction_type_name').on('change', function() {
    var type = $(this).val();
    if(type && type.toLowerCase().includes('(debit)')) {
        console.log('Debit transaction selected: ' + type);
        // You can add client-side warnings or UI changes here if needed
    }
});
JS;
$this->registerJs($script);
?>
