<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateFiles extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('files');
        $table
            ->addColumn('original_name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => true, 'default' => null])
            ->addColumn('description', 'text', ['null' => true, 'default' => null])
            ->addColumn('mime_type', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('size', 'integer', ['null' => false])
            ->addColumn('path_original', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('created_at_file', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addColumn('modified', 'datetime', ['null' => false])
            ->create();
    }
}
