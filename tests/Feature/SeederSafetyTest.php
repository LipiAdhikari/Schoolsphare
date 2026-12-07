<?php

namespace Tests\Feature;

use Database\Seeders\AcademicSeeder;
use Database\Seeders\AnnouncementSeeder;
use Database\Seeders\AttendanceSeeder;
use Database\Seeders\Concerns\PreventsProductionSeeding;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ExamSeeder;
use Database\Seeders\FeeSeeder;
use Database\Seeders\TimetableSeeder;
use Database\Seeders\UserProfilesSeeder;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Seeder;
use RuntimeException;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Tests\Fixtures\GuardedTestSeeder;
use Tests\TestCase;

class SeederSafetyTest extends TestCase
{
    /**
     * @return array<int, class-string<Seeder>>
     */
    private function demoSeeders(): array
    {
        return [
            DatabaseSeeder::class,
            AcademicSeeder::class,
            AnnouncementSeeder::class,
            AttendanceSeeder::class,
            ExamSeeder::class,
            FeeSeeder::class,
            TimetableSeeder::class,
            UserProfilesSeeder::class,
        ];
    }

    public function test_every_demo_seeder_uses_the_production_guard(): void
    {
        foreach ($this->demoSeeders() as $seeder) {
            $this->assertContains(
                PreventsProductionSeeding::class,
                class_uses_recursive($seeder),
                "{$seeder} must use the demo-data guard so --class cannot bypass it."
            );
        }
    }

    public function test_every_demo_seeder_aborts_in_production(): void
    {
        $this->app['env'] = 'production';

        foreach ($this->demoSeeders() as $seederClass) {
            try {
                $this->app->make($seederClass)->run();

                $this->fail("{$seederClass} did not abort in production.");
            } catch (RuntimeException $exception) {
                $this->assertStringContainsString(
                    'cannot run outside local/testing',
                    $exception->getMessage(),
                    "{$seederClass} must throw a clear guard exception."
                );
            }
        }
    }

    public function test_guard_throws_before_any_write_in_production(): void
    {
        $this->app['env'] = 'production';

        $seeder = new class extends Seeder
        {
            use PreventsProductionSeeding;

            public bool $reachedBody = false;

            public function run(): void
            {
                $this->guardDemoData();

                $this->reachedBody = true;
            }
        };

        try {
            $seeder->run();

            $this->fail('The demo-data guard did not throw in production.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('cannot run outside local/testing', $exception->getMessage());
        }

        $this->assertFalse($seeder->reachedBody, 'The guard must abort before any database write.');
    }

    public function test_guard_allows_local_and_testing_environments(): void
    {
        $seeder = new class extends Seeder
        {
            use PreventsProductionSeeding;

            public function run(): void
            {
                $this->guardDemoData();
            }
        };

        $this->app['env'] = 'local';
        $seeder->run();

        $this->app['env'] = 'testing';
        $seeder->run();

        $this->addToAssertionCount(2);
    }

    public function test_db_seed_class_option_exits_unsuccessfully_when_blocked(): void
    {
        $this->app['env'] = 'production';
        GuardedTestSeeder::$ran = false;

        $output = new BufferedOutput;

        $exitCode = $this->app->make(Kernel::class)->handle(
            new ArrayInput([
                'command' => 'db:seed',
                '--class' => GuardedTestSeeder::class,
                '--force' => true,
            ]),
            $output,
        );

        $this->assertSame(1, $exitCode, 'The Artisan command must exit with a failure status.');
        $this->assertStringContainsString('cannot run outside local/testing', $output->fetch());
        $this->assertFalse(GuardedTestSeeder::$ran, '--class must not bypass the demo-data guard.');
    }
}
