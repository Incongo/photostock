<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateFolders extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('folders');
        $table
            ->addColumn('parent_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('name', 'string', ['limit' => 150, 'null' => false])
            ->addColumn('slug', 'string', ['limit' => 180, 'null' => false])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addColumn('modified', 'datetime', ['null' => false])
            ->addIndex(['parent_id'])
            ->addIndex(['slug'], ['unique' => true])
            ->create();
    }
}
