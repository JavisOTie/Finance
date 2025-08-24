<?php

use app\models\Users;
use yii\helpers\Html;
use app\models\Account;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\TransactionTypes;
use kartik\datetime\DateTimePicker;


$users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $accounts = ArrayHelper::map(Account::find()->all(), 'account_id', 'account_name');
        $transactionTypes = ArrayHelper::map(TransactionTypes::find()->all(), 'transaction_type_id', 'transaction_type_name');
/** @var yii\web\View $this */
/** @var app\models\Transactions $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $users */
/** @var array $accounts */
/** @var array $transactionTypes */
?>

<div class="transactions-form container py-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'needs-validation'],
        'fieldConfig' => ['template' => "{label}\n{input}\n{hint}\n{error}"],
    ]); ?>

    <?= $form->field($model, 'account_id')->widget(Select2::classname(), [
        'data' => $accounts,
        'options' => ['placeholder' => 'Select Account...'],
        'pluginOptions' => [
            'allowClear' => true,
        ],
    ]) ?>

    <?= $form->field($model, 'user_id')->widget(Select2::classname(), [
        'data' => $users,
        'options' => ['placeholder' => 'Select User...'],
        'pluginOptions' => [
            'allowClear' => true,
        ],
    ]) ?>

    <?= $form->field($model, 'transaction_type_id')->widget(Select2::classname(), [
        'data' => $transactionTypes,
        'options' => ['placeholder' => 'Select Transaction Type...'],
        'pluginOptions' => [
            'allowClear' => true,
        ],
    ]) ?>

    <?= $form->field($model, 'amount')->textInput(['type' => 'number', 'min' => 0, 'step' => '0.01', 'class' => 'form-control']) ?>

    <?= $form->field($model, 'description')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>

    <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
        'options' => ['placeholder' => 'Select transaction date & time...'],
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd hh:ii:ss',
            'todayHighlight' => true,
        ]
    ]) ?>

    <div class="form-group mt-4">
        <?= Html::submitButton('<i class="bi bi-save"></i> Save Transaction', ['class' => 'btn btn-success btn-lg']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
