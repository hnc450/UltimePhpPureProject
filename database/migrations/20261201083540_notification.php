<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class Notification extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change(): void
    {
          $table = $this->table('messages');
            $table->addColumn('user_id', 'integer', ['null' => false])
                    ->addColumn('message', 'text', ['null' => false])
                    ->addColumn('is_read', 'boolean', ['default' => false])
                    ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
                    ->addColumn('read_at', 'timestamp', ['null' => true])
                    ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE', 'update' => 'NO_ACTION'])
                    ->create();
    }
}
