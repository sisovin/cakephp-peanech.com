<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Property Entity
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $price
 * @property string $location
 * @property string $type
 * @property int|null $bedrooms
 * @property int|null $bathrooms
 * @property string|null $area
 * @property int $agent_id
 * @property string $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime|null $updated
 *
 * @property \App\Model\Entity\Agent $agent
 * @property \App\Model\Entity\Favorite[] $favorites
 * @property \App\Model\Entity\Image[] $images
 * @property \App\Model\Entity\Payment[] $payments
 */
class Property extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'title' => true,
        'description' => true,
        'price' => true,
        'location' => true,
        'type' => true,
        'bedrooms' => true,
        'bathrooms' => true,
        'area' => true,
        'agent_id' => true,
        'status' => true,
        'created' => true,
        'updated' => true,
        'agent' => true,
        'favorites' => true,
        'images' => true,
        'payments' => true,
    ];
}
