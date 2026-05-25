<?php

use yii\db\Migration;

class m260325_091100_create extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('departamento', [
        'id' => $this->primaryKey(),
        'nombre' => $this->string()->notNull()->unique(),
        'descripcion' => $this->string(),
    ]);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('departamento');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260325_091100_create cannot be reverted.\n";

        return false;
    }
    */
}
