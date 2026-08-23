<?php

use yii\helpers\Html;

$this->title = 'Todo List';
?>

<h1><?= Html::encode($this->title) ?></h1>
<?= Html::a('Add Todo', ['create'], ['class' => 'btn btn-success']) ?>

<ul style="list-style: none; padding: 0;">

    <?php foreach ($todos as $todo): ?>
      <li style="<?= $todo->is_done ? 'text-decoration: line-through; opacity: 0.6;' : '' ?>">
    <strong><?= Html::encode($todo->title) ?></strong>

    <?php if ($todo->description): ?>
        <p><?= Html::encode($todo->description) ?></p>
    <?php endif; ?>

    <?= Html::a(
        $todo->is_done ? 'Undo' : 'Complete',
        ['complete', 'id' => $todo->id],
        [
            'class' => $todo->is_done
                ? 'btn btn-warning btn-sm'
                : 'btn btn-success btn-sm',
            'data' => ['method' => 'post'],
        ]
    ) ?>

    <?= Html::a('Edit', ['update', 'id' => $todo->id], [
        'class' => 'btn btn-primary btn-sm'
    ]) ?>

    <?= Html::a('Delete', ['delete', 'id' => $todo->id], [
        'class' => 'btn btn-danger btn-sm',
        'data' => [
            'method' => 'post',
            'confirm' => 'Are you sure you want to delete this todo?',
        ],
    ]) ?>
</li>


    <?php endforeach; ?>
</ul>
