<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

/**
 * ---------------------------------------------------------
 *  MIGRACIÓN: PHOTO_TAGS
 * ---------------------------------------------------------
 * Relación many-to-many entre photos y tags.
 *
 * Campos:
 *  - photo_id
 *  - tag_id
 *
 * Notas:
 *  - Índice único para evitar duplicados
 * ---------------------------------------------------------
 */
class CreatePhotoTags extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('photo_tags');

        $table
            ->addColumn('photo_id', 'integer', ['null' => false])
            ->addColumn('tag_id', 'integer', ['null' => false])
            ->addIndex(['photo_id', 'tag_id'], ['unique' => true])
            ->create();
    }
}
