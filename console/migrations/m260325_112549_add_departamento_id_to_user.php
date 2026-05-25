<?php

use yii\db\Migration;

class m260325_112549_add_departamento_id_to_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this-->addColumn('{{$user}}', 'departamento_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-user-departamento_id',
            '{{%user}}',
            'departamento_id',
            '{{%departamento}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-user-departamento_id', '{{%user}}');
        $this->dropColumn('{{%user}}', 'departamento_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260325_112549_add_departamento_id_to_user cannot be reverted.\n";

        return false;
    }
    */
}
