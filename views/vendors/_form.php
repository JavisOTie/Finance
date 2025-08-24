<?php

use yii\helpers\Html;
use app\models\Branches;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
$branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

/** @var yii\web\View $this */
/** @var app\models\Vendors $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $branches */

?>

<div class="vendors-form container py-4">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row g-3'], // Bootstrap 5 row with spacing
    ]); ?>

    <div class="col-md-6">
        <?= $form->field($model, 'branch_id')->widget(Select2::class, [
            'data' => $branches,
            'options' => ['placeholder' => 'Select Branch...'],
            'pluginOptions' => [
                'allowClear' => true,
            ],
        ]) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'vendor_name')->textInput(['maxlength' => true, 'class' => 'form-control form-control-lg']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'contact_info')->textInput(['maxlength' => true, 'class' => 'form-control form-control-lg']) ?>
    </div>

    <div class="col-12 mt-3">
        <?= Html::submitButton('<i class="bi bi-save"></i> Save', [
            'class' => 'btn btn-primary btn-lg'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
