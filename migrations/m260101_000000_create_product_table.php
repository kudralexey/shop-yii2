<?php

use yii\db\Migration;

class m260101_000000_create_product_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%product}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'price' => $this->decimal(10, 2)->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

        $this->batchInsert('{{%product}}', ['name', 'description', 'price'], [
            ['Ноутбук', 'Лёгкий ноутбук для работы и учёбы', 59990],
            ['Смартфон', 'Смартфон с хорошей камерой', 29990],
            ['Наушники', 'Беспроводные наушники с шумоподавлением', 7990],
            ['Клавиатура', 'Механическая клавиатура', 4990],
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%product}}');
    }
}
