<?php

namespace Twgroup\AuthenticationLog\Tests;

use Illuminate\Support\Carbon;
use Twgroup\AuthenticationLog\Models\AuthenticationLog;

class PruneAuthenticationLogsCommandTest extends TestCase
{
    public function test_prune_deletes_records_older_than_retention_days()
    {
        $user = TestUser::query()->create([
            'name' => 'Dave',
            'email' => 'dave@example.com',
            'password' => 'secret',
        ]);

        AuthenticationLog::query()->create([
            'authenticatable_type' => TestUser::class,
            'authenticatable_id' => $user->id,
            'login_at' => Carbon::now()->subDays(100),
            'login_successful' => true,
        ]);

        AuthenticationLog::query()->create([
            'authenticatable_type' => TestUser::class,
            'authenticatable_id' => $user->id,
            'login_at' => Carbon::now()->subDays(10),
            'login_successful' => true,
        ]);

        $this->artisan('authentication-log:prune')
            ->expectsOutput('Deleted 1 authentication log(s) older than 90 day(s).')
            ->assertExitCode(0);

        $this->assertSame(1, AuthenticationLog::query()->count());
    }

    public function test_prune_dry_run_does_not_delete()
    {
        AuthenticationLog::query()->create([
            'authenticatable_type' => null,
            'authenticatable_id' => null,
            'login_at' => Carbon::now()->subDays(120),
            'login_successful' => false,
        ]);

        $this->artisan('authentication-log:prune', ['--dry-run' => true])
            ->assertExitCode(0);

        $this->assertSame(1, AuthenticationLog::query()->count());
    }

    public function test_prune_with_invalid_days_does_not_delete()
    {
        AuthenticationLog::query()->create([
            'login_at' => Carbon::now()->subDays(200),
            'login_successful' => false,
        ]);

        $this->artisan('authentication-log:prune', ['--days' => 0])
            ->expectsOutput('Retention days must be greater than 0. No records were deleted.')
            ->assertExitCode(0);

        $this->assertSame(1, AuthenticationLog::query()->count());
    }
}
