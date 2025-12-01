<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateMessages extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/4/en/migrations.html#the-change-method
     *
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('messages');
        $table->addColumn('sender_id', 'integer', ['null' => false])
              ->addColumn('receiver_id', 'integer', ['null' => false])
              ->addColumn('subject', 'string', ['limit' => 255, 'null' => false])
              ->addColumn('message', 'text', ['null' => false])
              ->addTimestamps();
        $table->create();
    }
}
