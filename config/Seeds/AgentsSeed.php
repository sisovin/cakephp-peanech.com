<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

/**
 * Agents seed.
 */
class AgentsSeed extends AbstractSeed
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
                'user_id' => 2, // agent user
                'agency_name' => 'Peanech Real Estate',
                'phone' => '+855 92 800 801',
                'license_number' => 'REA-001',
            ],
        ];

        $table = $this->table('agents');
        $table->insert($data)->save();
    }
}