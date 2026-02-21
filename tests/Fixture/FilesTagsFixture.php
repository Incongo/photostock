<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FilesTagsFixture
 */
class FilesTagsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'file_id' => 1,
                'tag_id' => 1,
                'created' => '2026-02-06 12:38:10',
            ],
        ];
        parent::init();
    }
}
