<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Tabla de archivos (fotos).
 *
 * Gestiona:
 * - relación con carpetas
 * - relación N:N con tags
 * - metadatos básicos del archivo
 */
class FilesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('files');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        // Carpeta a la que pertenece el archivo
        $this->belongsTo('Folders', [
            'foreignKey' => 'folder_id',
            'joinType' => 'LEFT',
        ]);

        // Tags asociados al archivo
        $this->belongsToMany('Tags', [
            'joinTable' => 'files_tags',
            'foreignKey' => 'file_id',
            'targetForeignKey' => 'tag_id',
        ]);
    }

    /**
     * Validaciones de archivo.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('original_name', 'El nombre original es obligatorio.')
            ->notEmptyString('mime_type', 'El tipo MIME es obligatorio.')
            ->notEmptyString('path_original', 'La ruta del archivo es obligatoria.')
            ->integer('size', 'El tamaño debe ser un número entero.');

        return $validator;
    }
}
