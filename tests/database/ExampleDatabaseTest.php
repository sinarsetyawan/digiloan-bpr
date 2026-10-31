<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\Database\Seeds\ExampleSeeder;
use Tests\Support\Models\ExampleModel;

/**
 * @internal
 */
final class ExampleDatabaseTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    // $refresh (default true) forces a full migration regress() before this test runs.
    // Once other test classes in the same PHPUnit process fully migrate the 'App' namespace
    // (needed for real feature tests, see tests/database/*KendaraanScoringTest.php etc.),
    // regress() tries to roll EVERY applied migration back — including pre-existing ones with
    // SQLite-incompatible down() steps unrelated to this file. Disabling refresh here avoids
    // that entirely; this file only needs 'latest', never a rollback.
    protected $refresh     = false;
    protected $migrateOnce = true;
    // ExampleSeeder does plain (non-idempotent) inserts, so it must only run once per class
    // now that $refresh no longer wipes the DB between each test in this class.
    protected $seedOnce = true;
    protected $seed     = ExampleSeeder::class;

    public function testModelFindAll(): void
    {
        $model = new ExampleModel();

        // Get every row created by ExampleSeeder
        $objects = $model->findAll();

        // Make sure the count is as expected
        $this->assertCount(3, $objects);
    }

    public function testSoftDeleteLeavesRow(): void
    {
        $model = new ExampleModel();
        $this->setPrivateProperty($model, 'useSoftDeletes', true);
        $this->setPrivateProperty($model, 'tempUseSoftDeletes', true);

        /** @var stdClass $object */
        $object = $model->first();
        $model->delete($object->id);

        // The model should no longer find it
        $this->assertNull($model->find($object->id));

        // ... but it should still be in the database
        $result = $model->builder()->where('id', $object->id)->get()->getResult();

        $this->assertCount(1, $result);
    }
}
