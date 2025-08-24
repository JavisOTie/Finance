<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\datetime\DateTimePicker; // using Kartik datetime picker

/** @var yii\web\View $this */
/** @var app\models\Branches $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="branches-form container mt-4">

    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Branch Details</h5>
        </div>
        <div class="card-body p-4">

            <?php $form = ActiveForm::begin([
                'options' => ['class' => 'needs-validation'],
            ]); ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'branch_name')
                        ->textInput(['maxlength' => true, 'class' => 'form-control'])
                        ->label('Branch Name') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'branch_code')
                        ->textInput(['maxlength' => true, 'class' => 'form-control'])
                        ->label('Branch Code') ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'location')
                        ->textInput(['maxlength' => true, 'class' => 'form-control'])
                        ->label('Location') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'created_at')->widget(DateTimePicker::classname(), [
                        'options' => ['placeholder' => 'Select creation date/time ...'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'todayHighlight' => true,
                            'format' => 'yyyy-mm-dd hh:ii:ss'
                        ]
                    ])->label('Created At') ?>
                </div>
            </div>

            <?php if (!$model->isNewRecord): // Show only when updating ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <?= $form->field($model, 'updated_at')->widget(DateTimePicker::classname(), [
                            'options' => ['placeholder' => 'Select update date/time ...'],
                            'pluginOptions' => [
                                'autoclose' => true,
                                'todayHighlight' => true,
                                'format' => 'yyyy-mm-dd hh:ii:ss'
                            ]
                        ])->label('Updated At') ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="form-group mt-3">
                <?= Html::submitButton('<i class="bi bi-save"></i> Save', [
                    'class' => 'btn btn-success px-4 rounded-pill'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
