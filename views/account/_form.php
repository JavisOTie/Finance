<?php 

use yii\helpers\Html;
use app\models\Branches;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use app\models\AccountTypes;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\Account $model */
/** @var yii\widgets\ActiveForm $form */

// Fetch branch list for dropdown
$branches = Branches::find()->all();
$branchList = ArrayHelper::map($branches, 'branch_id', 'branch_name');

// Fetch account types list for dropdown
$accountTypes = AccountTypes::find()->all();
$accountTypeList = ArrayHelper::map($accountTypes, 'account_type_id', 'type_name');

?>

<div class="account-form container mt-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3'], // Bootstrap 5 grid
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{hint}\n{error}",
            'labelOptions' => ['class' => 'form-label'],
            'inputOptions' => ['class' => 'form-control'],
        ],
    ]); ?>

    <!-- Branch Select2 -->
    <div class="col-md-6">
        <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
            'data' => $branchList,
            'options' => ['placeholder' => 'Select Branch...'],
            'pluginOptions' => [
                'allowClear' => true,
                'width' => '100%',
            ],
        ]) ?>
    </div>

    <!-- Account Type Select2 -->
    <div class="col-md-6">
        <?= $form->field($model, 'account_type_id')->widget(Select2::classname(), [
            'data' => $accountTypeList,
            'options' => ['placeholder' => 'Select Account Type...'],
            'pluginOptions' => [
                'allowClear' => true,
                'width' => '100%',
            ],
        ]) ?>
    </div>

    <!-- Account Name -->
    <div class="col-md-6">
        <?= $form->field($model, 'account_name')->textInput(['maxlength' => true]) ?>
    </div>

    <!-- Balance -->
    <div class="col-md-6">
        <?= $form->field($model, 'balance')->textInput(['maxlength' => true]) ?>
    </div>

    <!-- Created At - DateTimePicker -->
    <div class="col-md-6">
        <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
            'options' => ['placeholder' => 'Select date & time...'],
            'pluginOptions' => [
                'autoclose' => true,
                'todayHighlight' => true,
                'format' => 'yyyy-mm-dd hh:ii:ss',
            ],
        ]) ?>
    </div>

    <div class="col-12">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
