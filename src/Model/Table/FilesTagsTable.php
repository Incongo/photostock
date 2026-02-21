<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

/**
 * Tabla de unión files_tags.
 *
 * Representa la relación N:N entre:
 * - Files
 * - Tags
 */
class FilesTagsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('files_tags');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        // Archivo asociado
        $this->belongsTo('Files', [
            'foreignKey' => 'file_id',
        ]);

        // Tag asociado
        $this->belongsTo('Tags', [
            'foreignKey' => 'tag_id',
        ]);
    }
}
