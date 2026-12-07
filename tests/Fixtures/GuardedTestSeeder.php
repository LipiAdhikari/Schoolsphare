<?php

namespace Tests\Fixtures;

use Database\Seeders\Concerns\PreventsProductionSeeding;
use Illuminate\Database\Seeder;

/**
 * Fixture used to prove that the demo-data guard aborts before any write and
 * that Artisan reports a failing exit code.
 */
class GuardedTestSeeder extends Seeder
{
    use PreventsProductionSeeding;

    public static bool $ran = false;

    public function run(): void
    {
        $this->guardDemoData();

        static::$ran = true;
    }
}
