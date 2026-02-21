<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Tabla de tags.
 *
 * Gestiona:
 * - relación N:N con archivos
 */
class TagsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('tags');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        // Archivos asociados a este tag
        $this->belongsToMany('Files', [
            'joinTable' => 'files_tags',
            'foreignKey' => 'tag_id',
            'targetForeignKey' => 'file_id',
        ]);
    }

    /**
     * Validaciones de tag.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('name', 'El nombre del tag es obligatorio.');

        return $validator;
    }
}
