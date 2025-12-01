<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateAgents extends BaseMigration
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
        $table = $this->table('agents');
        $table->addColumn('user_id', 'integer', ['null' => false])
              ->addColumn('agency_name', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('phone', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('license_number', 'string', ['limit' => 100, 'null' => true])
              ->addTimestamps();
        $table->create();
    }
}
