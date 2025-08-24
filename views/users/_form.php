<?php

use app\models\Roles;
use yii\helpers\Html;
use app\models\Branches;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\Users $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="users-form card shadow-lg p-4 rounded-3 bg-light">

    <h3 class="mb-4 text-center text-primary fw-bold">
        <?= $model->isNewRecord ? 'Create User' : 'Update User' ?>
    </h3>

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'needs-validation'],
    ]); ?>

    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'username')->textInput([
                'maxlength' => true, 
                'placeholder' => 'Enter Username',
                'class' => 'form-control form-control-lg'
            ]) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'email')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter Email',
                'class' => 'form-control form-control-lg'
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'password_hash')->passwordInput([
                'maxlength' => true, 
                'placeholder' => 'Enter Password',
                'class' => 'form-control form-control-lg'
            ]) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'role_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Roles::find()->all(), 'role_id', 'role_name'),
                'options' => ['placeholder' => 'Select Role...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'branch_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name'),
                'options' => ['placeholder' => 'Select Branch...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'status')->dropDownList([
                1 => 'Active',
                0 => 'Inactive',
            ], ['prompt' => 'Select Status', 'class' => 'form-select form-select-lg']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Select Created Date & Time...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'todayHighlight' => true,
                    'format' => 'yyyy-mm-dd hh:ii:ss'
                ]
            ]) ?>
        </div>

        <?php if (!$model->isNewRecord): // ✅ only show when updating ?>
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'updated_at')->widget(DateTimePicker::classname(), [
                    'options' => ['placeholder' => 'Select Updated Date & Time...'],
                    'pluginOptions' => [
                        'autoclose' => true,
                        'todayHighlight' => true,
                        'format' => 'yyyy-mm-dd hh:ii:ss'
                    ]
                ]) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="form-group text-center mt-4">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Create User' : 'Update User', 
            ['class' => $model->isNewRecord ? 'btn btn-success btn-lg px-5' : 'btn btn-primary btn-lg px-5']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
