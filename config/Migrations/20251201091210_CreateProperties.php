<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateProperties extends BaseMigration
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
        $table = $this->table('properties');
        $table->addColumn('title', 'string', ['limit' => 255, 'null' => false])
              ->addColumn('description', 'text', ['null' => true])
              ->addColumn('price', 'decimal', ['precision' => 15, 'scale' => 2, 'null' => false])
              ->addColumn('location', 'string', ['limit' => 255, 'null' => false])
              ->addColumn('type', 'string', ['limit' => 50, 'null' => false])
              ->addColumn('bedrooms', 'integer', ['null' => true])
              ->addColumn('bathrooms', 'integer', ['null' => true])
              ->addColumn('area', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => true])
              ->addColumn('agent_id', 'integer', ['null' => false])
              ->addColumn('status', 'string', ['limit' => 50, 'null' => false, 'default' => 'available'])
              ->addTimestamps();
        $table->create();
    }
}
