<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

/**
 * Users seed.
 */
class UsersSeed extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            [
                'username' => 'peanech_admin',
                'email' => 'admin@peanech.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'admin',
            ],
            [
                'username' => 'agent1',
                'email' => 'agent@peanech.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'agent',
            ],
        ];

        $table = $this->table('users');
        $table->insert($data)->save();
    }
}