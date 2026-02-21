<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

/**
 * ---------------------------------------------------------
 *  MIGRACIÓN: PHOTOS
 * ---------------------------------------------------------
 * Estructura base para almacenar fotografías.
 *
 * Campos:
 *  - id               → PK
 *  - filename         → nombre físico del archivo
 *  - original_name    → nombre original subido por el usuario
 *  - title            → título opcional
 *  - description      → descripción opcional
 *  - created          → timestamp
 *  - modified         → timestamp
 *
 * Notas:
 *  - No guardamos la imagen en la BD, solo el nombre.
 *  - La carpeta de uploads será /webroot/uploads/
 * ---------------------------------------------------------
 */
class CreatePhotos extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('photos');

        $table
            ->addColumn('filename', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('original_name', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('title', 'string', [
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('description', 'text', [
                'null' => true,
            ])
            ->addTimestamps('created', 'modified')
            ->create();
    }
}
