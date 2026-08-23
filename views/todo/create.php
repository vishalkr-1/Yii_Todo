<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Todo';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>

<?= $form->field($model, 'is_done')->checkbox() ?>

<?= Html::submitButton('Save Todo', ['class' => 'btn btn-success']) ?>

<?php ActiveForm::end(); ?>
