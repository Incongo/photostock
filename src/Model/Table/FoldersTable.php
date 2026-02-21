<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Tabla de carpetas.
 *
 * Gestiona:
 * - jerarquía padre/hijo
 * - relación con archivos
 */
class FoldersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('folders');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        // Carpeta padre (self-relation)
        $this->belongsTo('ParentFolders', [
            'className' => 'Folders',
            'foreignKey' => 'parent_id',
        ]);

        // Carpetas hijas
        $this->hasMany('ChildFolders', [
            'className' => 'Folders',
            'foreignKey' => 'parent_id',
        ]);

        // Archivos dentro de la carpeta
        $this->hasMany('Files', [
            'foreignKey' => 'folder_id',
        ]);
    }

    /**
     * Validaciones de carpeta.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('name', 'El nombre es obligatorio.');

        return $validator;
    }
}
