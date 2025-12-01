<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddForeignKeys extends BaseMigration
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
        $this->table('agents')
            ->addForeignKey('user_id', 'users', 'id')
            ->update();

        $this->table('properties')
            ->addForeignKey('agent_id', 'agents', 'id')
            ->update();

        $this->table('images')
            ->addForeignKey('property_id', 'properties', 'id')
            ->update();

        $this->table('favorites')
            ->addForeignKey('user_id', 'users', 'id')
            ->addForeignKey('property_id', 'properties', 'id')
            ->update();

        $this->table('messages')
            ->addForeignKey('sender_id', 'users', 'id')
            ->addForeignKey('receiver_id', 'users', 'id')
            ->update();

        $this->table('payments')
            ->addForeignKey('user_id', 'users', 'id')
            ->addForeignKey('property_id', 'properties', 'id', ['delete' => 'SET_NULL'])
            ->update();
    }
}
