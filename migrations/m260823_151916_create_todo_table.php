<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%todo}}`.
 */
class m260823_151916_create_todo_table extends Migration
{
    /**
     * {@inheritdoc}
     */
  public function safeUp()
{
    $this->createTable('{{%todo}}', [
        'id' => $this->primaryKey(),
        'title' => $this->string(255)->notNull(),
        'description' => $this->text(),
        'is_done' => $this->boolean()->defaultValue(false),
    ]);
}


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%todo}}');
    }
}
