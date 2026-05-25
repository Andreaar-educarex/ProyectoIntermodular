<?php

use yii\db\Migration;

class m260325_092143_add_nif_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user}}', 'nif', $this->string(9));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%user}}', 'nif');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260325_092143_add_nif_to_user_table cannot be reverted.\n";

        return false;
    }
    */
}
