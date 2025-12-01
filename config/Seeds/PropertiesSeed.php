<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

/**
 * Properties seed.
 */
class PropertiesSeed extends AbstractSeed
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
                'title' => 'Modern Condo in Chamkarmon',
                'description' => 'Beautiful 2-bedroom condo with modern amenities, fully furnished, close to shopping centers and restaurants.',
                'price' => 150000,
                'location' => 'Chamkarmon, Phnom Penh',
                'type' => 'Apartment',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area' => 85,
                'agent_id' => 1,
                'status' => 'available',
            ],
            [
                'title' => 'Luxury Villa in Toul Kork',
                'description' => 'Spacious 4-bedroom villa with private pool, garden, and modern design. Perfect for families.',
                'price' => 450000,
                'location' => 'Toul Kork, Phnom Penh',
                'type' => 'Villa',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area' => 250,
                'agent_id' => 1,
                'status' => 'available',
            ],
            [
                'title' => 'Commercial Office Space',
                'description' => 'Prime commercial space in the heart of the business district, suitable for offices or retail.',
                'price' => 5000,
                'location' => 'Central Business District, Phnom Penh',
                'type' => 'Commercial',
                'bedrooms' => null,
                'bathrooms' => 2,
                'area' => 200,
                'agent_id' => 1,
                'status' => 'available',
            ],
            [
                'title' => 'Townhouse for Rent',
                'description' => 'Modern townhouse with 3 bedrooms, 2 bathrooms, parking space, and garden.',
                'price' => 1200,
                'location' => '7 Makara, Phnom Penh',
                'type' => 'Townhouse',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area' => 180,
                'agent_id' => 1,
                'status' => 'available',
            ],
            [
                'title' => 'Beachfront Condo in Sihanoukville',
                'description' => 'Stunning beachfront condo with ocean views, 2 bedrooms, fully furnished.',
                'price' => 220000,
                'location' => 'Sihanoukville',
                'type' => 'Apartment',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area' => 95,
                'agent_id' => 1,
                'status' => 'available',
            ],
            [
                'title' => 'Traditional House in Siem Reap',
                'description' => 'Beautiful traditional Cambodian house with modern amenities, close to Angkor Wat.',
                'price' => 180000,
                'location' => 'Siem Reap',
                'type' => 'House',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area' => 150,
                'agent_id' => 1,
                'status' => 'available',
            ],
        ];

        $table = $this->table('properties');
        $table->insert($data)->save();
    }
}