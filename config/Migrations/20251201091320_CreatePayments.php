<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreatePayments extends BaseMigration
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
        $table = $this->table('payments');
        $table->addColumn('user_id', 'integer', ['null' => false])
              ->addColumn('property_id', 'integer', ['null' => true])
              ->addColumn('amount', 'decimal', ['precision' => 15, 'scale' => 2, 'null' => false])
              ->addColumn('payment_method', 'string', ['limit' => 50, 'null' => false])
              ->addColumn('transaction_id', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('status', 'string', ['limit' => 50, 'null' => false, 'default' => 'pending'])
              ->addTimestamps();
        $table->create();
    }
}
