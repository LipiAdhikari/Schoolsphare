<?php

namespace Database\Seeders\Concerns;

use RuntimeException;

/**
 * Blocks demo data from being seeded outside local/testing.
 *
 * Every demo seeder calls this guard at the start of run(), so invoking a
 * single seeder with `db:seed --class=...` cannot bypass the protection. The
 * guard throws before any database write, which also makes the Artisan
 * command exit with a non-zero status.
 */
trait PreventsProductionSeeding
{
    protected function guardDemoData(): void
    {
        if (app()->environment(['local', 'testing'])) {
            return;
        }

        $message = static::class.' contains demo data and cannot run outside local/testing. '
            .'Create real records through the admin portal instead.';

        $this->command?->error($message);

        throw new RuntimeException($message);
    }
}
