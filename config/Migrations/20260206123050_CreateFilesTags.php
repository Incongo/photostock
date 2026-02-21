<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateFilesTags extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('files_tags');
        $table
            ->addColumn('file_id', 'integer', ['null' => false])
            ->addColumn('tag_id', 'integer', ['null' => false])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addIndex(['file_id'])
            ->addIndex(['tag_id'])
            ->addIndex(['file_id', 'tag_id'], ['unique' => true])
            ->create();
    }
}
